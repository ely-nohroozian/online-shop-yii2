<?php


namespace common\components;


use common\models\general\Collection;
use common\models\general\File;
use common\models\Settings;
use common\settings\shop\Product as ProductSetting;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\web\UploadedFile;

class SettingModel
{
    public static function rules()
    {
        return [];
    }

    final public static function setConfig($variable, $value)
    {
        $namespace = str_replace(["/", "\\"], "_", get_called_class());
        $setting = Settings::find()->andWhere(['name' => $namespace . "_" . $variable])->one();
        if (empty($setting)) {
            $setting = new Settings();
            $setting->name = $namespace . "_" . $variable;
        }

        foreach (static::rules() as $rules) {
            if (in_array($variable, $rules[0])) {
                switch ($rules[1]) {
                    default:
                        $setting->value = $value;
                        break;
                    case 'array':
                        $setting->value = json_encode($value);
                        break;
                    case 'file':
                        $image = UploadedFile::getInstances($setting, 'name');
                        if (!empty($image)) {
                            $currentFile = self::getConfig($variable);
                            $fileId = FileManager::uploadSingleFile(current($image));
                            if ($fileId && !empty($currentFile)) {
                                $currentFile->delete();
                            }
                            $setting->value = $fileId;
                        }
                        break;
                    case 'collection':
                        $image = UploadedFile::getInstances($setting, 'name');
                        if (!empty($image)) {
                            if (empty($setting->value)) {
                                $collection = new Collection();
                                $collection->name = "";
                                $collection->save();
                                $setting->value = $collection->id;
                            }
                            /**
                             * @var $currentFile Collection
                             */
                            $currentCollection = self::getConfig($variable);
                            $currentCollection->deleteFiles();
                            FileManager::uploadMultipleFile($image);
                        }
                        break;
                }
            }
        }


        if (!$setting->save()) {
            throw new \Exception(Html::errorSummary($setting));
        }
    }

    final public static function getConfig($variable, $default = null)
    {
        $namespace = str_replace(["/", "\\"], "_", get_called_class());
        $setting = Settings::find()->andWhere(['name' => $namespace . "_" . $variable])->one();
        foreach (static::rules() as $rules) {
            if (in_array($variable, $rules[0])) {
                switch ($rules[1]) {
                    case 'array':
                        if(!empty($setting->value)){
                            $result =  json_decode($setting->value);
                            if(is_array($result)){
                                return $result;
                            }else{
                                return [];
                            }
                        }
                        return [];
                    case 'file':
                        return File::findOne(['id' => $setting->value]);
                        break;
                    case 'collection':
                        return Collection::findOne(['id' => $setting->value]);
                        break;
                }
            }
        }
        if(!empty($setting)){
            return $setting->value;
        }
        return $default;
    }

    public static function getAttributes()
    {

        return [
            'variable' => 'label'
        ];
    }

    public static function getNamespace()
    {
        return str_replace(["/", "\\"], "_", get_called_class());
    }

    public static function getModelName()
    {
        $name = explode("\\", get_called_class());
        return end($name);
    }

    public static function getModel()
    {

    }

    public static function getData()
    {

        $namespace = self::getNamespace();
        $variables = [];
        foreach (static::getAttributes() as $var => $lbl) {
            $variables[] = $namespace . "_" . $var;
        }
        $setting = Settings::find()->andWhere(['in', 'name', $variables])->all();
        $data = ArrayHelper::map($setting, 'name', 'value');

        foreach (static::getAttributes() as $variable => $label) {
            if (!isset($data[$namespace . "_" . $variable])) {
                $data[$variable] = null;
            } else {
                $data[$variable] = $data[$namespace . "_" . $variable];
            }
        }

        return $data;
    }
}