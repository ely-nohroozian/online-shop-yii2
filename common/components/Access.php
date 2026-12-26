<?php

namespace common\components;

use common\models\group\GroupAdmins;
use common\models\group\GroupRules;
use common\models\log\ErrorLog;
use phpDocumentor\Reflection\Types\Self_;
use Yii;
use \yii\db\ActiveRecord;
use yii\helpers\Html;

class Access
{

    public static function camel2dashed($name){
        return strtolower(preg_replace('/([a-zA-Z])(?=[A-Z])/', '$1-', $name));
    }

    static function getControllersActions()
    {
        $controllerlist = [];
        if ($handle = opendir('../controllers')) {
            while (false !== ($file = readdir($handle))) {
                if ($file != "." && $file != ".." && substr($file, strrpos($file, '.') - 10) == 'Controller.php') {
                    $controllerlist[] = $file;
                }
            }
            closedir($handle);
        }
        asort($controllerlist);
        $fulllist = [];
        foreach ($controllerlist as $controller):
            $handle = fopen('../controllers/' . $controller, "r");
            $controllerName = self::camel2dashed(substr($controller, 0, -14));
            if ($handle) {
                while (($line = fgets($handle)) !== false) {
                    if (preg_match('/public function action(.*?)\(/', $line, $display)):
                        if (strlen($display[1]) > 2):
                            $fulllist[$controllerName][] = self::camel2dashed($display[1]);
                        endif;
                    endif;
                }
            }
            fclose($handle);
        endforeach;
        return $fulllist;
    }

    static function getUserGroups(){

        $groups = GroupAdmins::find()
            ->select(['group_id'])
            ->where(['user_id' => 1])
            ->indexBy(['group_id'])
            ->asArray()->all();
        return $groups;
    }

    static function hasAccess($rule){
        $group_list = array_keys(self::getUserGroups());
        $rules = GroupRules::find()
            ->andWhere(['in', 'group_id', $group_list])
            ->select(['status'])
            ->andWhere(['path' => $rule])
            ->andWhere(['status' => 1])
            ->indexBy(['status'])
//                    ->createCommand()->getRawSql();
//            ->all();
        ->count();
//        var_dump($rules);die;
        if($rules > 0 ){
            return true;
        }
        return false;
    }

    public static function getControllerName(\yii\web\Controller $controller){
        return self::camel2dashed($controller->id."/".$controller->action->id);
    }

}
