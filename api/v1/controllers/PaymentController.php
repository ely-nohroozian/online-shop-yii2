<?php

namespace api\v1\controllers;

use common\components\EventManager;
use common\components\Payment;
use common\components\payment\Zibal;
use common\components\ReturnStatus;
use common\components\Security;
use common\components\shop\BascketComponent;
use common\models\buy\Factor;
use common\models\buy\OnSale;
use common\models\product\Product;
use common\models\User;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\Url;


class PaymentController extends MainController
{

    /**
     * @var Zibal
     */
    private $paymentGateway;


    public function actionGo(){
        $id = Yii::$app->request->get('factor_id');
        $uuid = Yii::$app->request->get('uuid');
        $user_id = Security::getDecryptWeek($uuid);

        $user = User::findOne($user_id);
        if($user){
            Yii::$app->user->login($user);
        }

        $factor = Factor::find()
            ->andWhere(['id' => $id])
            ->andWhere(['user_id' => $user_id])
            ->one();

        if(!empty($factor)){
            $paymentGateway = new Zibal();
            $paymentGateway->setCallBackUrl(\yii\helpers\Url::to(
                ['payment/callback',
                    'factor_id' => $id,
                    'platform' => 'mobile',
                    'uuid' => Security::getEncryptWeek($user_id)
                ], 'https'));
            $request = $paymentGateway->request($factor->price,'Test Payment description',null,null,['factory_id'=>$id,'time'=>time()]);
            if($request)
            {
                return $this->redirect($paymentGateway->getRequestUrl());
            }else{
                echo $paymentGateway->getError();
                die;
            }
        }

//        return ReturnStatus::success([
//            'url' => 'https://www.example.com/bank'
//        ]);



//        Payment::request();
    }

    public function actionCallback($factor_id)
    {
        Yii::$app->response->format = Yii::$app->response::FORMAT_HTML;

        $user_id = Security::getDecryptWeek(Yii::$app->request->get('uuid'));

        $factor = Factor::find()
             ->andWhere(['id' => $factor_id])
            ->andWhere(['user_id' => Yii::$app->user->getId()])
            ->one();


        if(!empty($factor) && $factor->status != Factor::STATUS_COMPLETED){
            try{
//                $user = User::findOne($user_id);
//                if($user)
                {
                    $this->paymentGateway = new Zibal();
                    if($this->paymentGateway->verify(Yii::$app->request->get('trackId'), $factor->price)) {
                        $factor->status = Factor::STATUS_COMPLETED;
                        $factor->save();
                        $rfid = $this->paymentGateway->getRefId();
                        try{
                            EventManager::RunEvent(EventManager::EVENT_COMPLETE_BUY, [
                                'factor_id' => $factor->id,
                            ]);
                        }catch (\Exception $exception){
                            var_dump($exception->getMessage());die;
                        }
                        return $this->render('success');
                    }else{
                        return $this->render('failed');
                    }
                }
                return $this->render('failed');
            }catch (\Exception $e){
//                var_dump(11, $e->getMessage());die;
                Yii::error('Exception: ' . $e->getMessage(), 'payment\callback');
            }
        }else{
            return $this->render('failed');
        }
    }

    public function actionVerify(){

        // after success pay
        if(true){
            try{
                EventManager::RunEvent(EventManager::EVENT_COMPLETE_BUY);
            }catch (\Exception $exception){

            }
        }
    }

    public function actionOff($code){
//        if (empty($this->getBodyParam('code'))) {
//            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES, ['code']);
//        }
//        $code = $this->getBodyParam('code');
        if($code == 'off'){
            $info = array_merge(
                [
                    'off_price' => 2000,
                ]
                ,CartController::getPrice());
            return ReturnStatus::success($info);
        }
        return ReturnStatus::failed(ReturnStatus::INVALID_OFF_CODE);

    }
    public function actionType(){
        $type = [
            [
                'id' => 1,
                'title' => 'پرداحت آنلاین',
                'description' => 'پرداخت از طریق درگاه ملت',
            ],
//            [
//                'id' => 2,
//                'title' => 'کارت به کارت',
//                'description' => 'پرداخت درب منزل پس از تحویل',
//            ],
        ];
        $info = array_merge(CartController::getPrice(), [
            'payment' => Url::to(['go',
                'factor_id' => BascketComponent::getFactor()->id,
                'uuid' => Security::getEncryptWeek(Yii::$app->user->getId()),
            ], 'https'),
            'type' => $type
        ]);
        return ReturnStatus::success($info);
    }


}
