<?php

namespace frontend\controllers;

use common\models\general\Banner;
use common\models\general\BannerLog;
use Yii;
use yii\filters\VerbFilter;

/**
 * AddressController implements the CRUD actions for Address model.
 */
class BannerController extends MainController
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

    /**
     * Lists all Address models.
     * @return mixed
     */
    public function actionGo($id)
    {
        $banner = Banner::findOne($id);
        if(empty($banner)){
            $log = new BannerLog();
            $log->banner_id = $id;
            if(!Yii::$app->user->isGuest){
                $log->user_id = Yii::$app->user->id;
            }
            $log->save();
        }
        return $this->redirect($banner->url);
    }

}
