<?php

namespace common\components;

use common\models\log\ErrorLog;
use phpDocumentor\Reflection\Types\Self_;
use Yii;
use \yii\db\ActiveRecord;
use yii\helpers\Html;

class ErrorLogger
{

    private static function _log($description, $errorType , $platform){
        $headers = Yii::$app->request->headers;

        $errorLog = new \common\models\log\ErrorLog();
        $errorLog->created_at = time();
        $errorLog->path =  Yii::$app->controller->id . '/' . Yii::$app->controller->action->id;
        $errorLog->txt = $description;
        $errorLog->type = $errorType;
        $errorLog->platform =$platform;
//        $errorLog->device_id = JwtComponent::getFcmToken();
//        $errorLog->ip = Yii::$app->request->getUserIP();
        if($errorLog->save()){
            return true;
        }else{
            return false;
        }
    }

// save error log
    public static function model(ActiveRecord $model , $platform)
    {
        self::_log(Html::errorSummary($model), ErrorLog::TYPE_ERROR_MODEL , $platform);
    }




}
