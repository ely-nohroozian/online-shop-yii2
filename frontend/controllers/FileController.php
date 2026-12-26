<?php

namespace frontend\controllers;

use common\components\FileManager;
use Yii;
use yii\filters\VerbFilter;

/**
 * AddressController implements the CRUD actions for Address model.
 */
class FileController extends MainController
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }


    public function actionImage($url, $options = []){
        $matches = [];
        $pattern = "/\/media\/collection\/([0-9]*)\/([0-9]*)\/([0-9]*)(\.)(jpg|png)$/";
        preg_match($pattern,$url,$matches);

        if(!empty($matches)){
            $path = $matches[2]."/".$matches[3].".".$matches[5];
            $resized = FileManager::getResizedUrl($path);
            return $resized;
        }
        return $url;

    }


}
