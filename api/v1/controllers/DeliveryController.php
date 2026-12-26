<?php

namespace api\v1\controllers;

use common\components\JwtComponent;
use common\components\ReturnStatus;
use common\models\buy\Address;
use common\models\buy\Factor;

class DeliveryController extends MainController
{

    protected $loginedActions = ['Time'];


    public function actionTime()
    {
        $factor_id  = $this->getBodyParam('factor_id');
        $deliveritime = [];
        for ($i=0; $i < 10; $i++){
            $deliveritime[] =[
                'id' =>  $i+1,
                'title' => \Yii::$app->jdate->date("j F ", strtotime("+$i day")),
                'status' => ($i < 2) ? false :true
            ];
        }
        return ReturnStatus::success($deliveritime);
    }

    public function actionMethod(){

        $deliveritime = [];
        for ($i=0; $i < 10; $i++){
            $deliveritime[] =[
                'id' =>  $i+1,
                'title' => \Yii::$app->jdate->date("j F ", strtotime("+$i day")),
                'status' => ($i < 2) ? false :true
            ];
        }

        $deliveryMethods = [
            [
                'id' => 1,
                'title' => 'ارسال فوری',
                'description' => 'هزینه ارسال : 12.000 تومان',
                'price' => 12000,
                'times' =>  $deliveritime
            ],
            [
                'id' => 2,
                'title' => 'ارسال عادی',
                'description' => 'هزینه رایگان',
                'price' => 0,
                'times' =>  []
            ],
        ];
        $info = array_merge([
            'methods' => $deliveryMethods,
        ],CartController::getPrice());
        return ReturnStatus::success($info);
    }



}
