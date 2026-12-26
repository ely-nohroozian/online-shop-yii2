<?php

namespace api\v1\controllers;

use common\components\JwtComponent;
use common\components\ReturnStatus;
use common\models\user\product\Alert;
use Yii;
use yii\data\ActiveDataProvider;


class AlertController extends MainController
{

    protected $loginedActions = ['submit', 'list'];

    public function actionSubmit()
    {


        if (empty($this->bodyParams['product_id'])) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES, ['product_id']);
        }

        if (!$this->validateProductId($this->bodyParams['product_id'])) {
            return ReturnStatus::failed(ReturnStatus::INVALID_DATA);
        }
        $isExist = Alert::findOne(['product_id' =>$this->bodyParams['product_id'] ]);

        if(!empty($isExist)){
            return ReturnStatus::failed(ReturnStatus::DONE_BEFORE);
        }else{
            $model = new Alert();
            $model->product_id = $this->bodyParams['product_id'];
            $model->user_id = \Yii::$app->user->getId() ;
            if ($model->save()) {
                return ReturnStatus::success();
            }
        }


    }

    public function actionList()
    {

        $page = Yii::$app->request->get('page');
        $perPage = Yii::$app->request->get('perPage');

        $items = new ActiveDataProvider([
            'query' => Alert::find()
                ->where(['user_id' => \Yii::$app->user->getId()])
                ->limit($perPage)
                ->offset($page * $perPage),
            'pagination' => [
                'page' => $page,
                'pageSize' => !$perPage ? '6' : $perPage],
        ]);

        if ($items->totalCount > 0) {
            return ReturnStatus::success($items->getModels());
        } else {
            return ReturnStatus::failed(ReturnStatus::NOT_FOUND);
        }


    }

}
