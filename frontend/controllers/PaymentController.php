<?php


namespace frontend\controllers;

use common\components\delivery\postbar\Postbar;
use common\components\EventManager;
use common\components\payment\Zarinpal;
use common\components\payment\Zibal;
use common\components\shop\BascketComponent;
use common\models\buy\Address;
use common\models\buy\Cart;
use common\models\buy\Factor;
use common\models\buy\FactorDelivery;
use common\models\product\Product;
use common\models\product\ProductSearch;
use common\models\property\PropertyAddedPrice;
use frontend\widgets\BasketControllerWidget;
use http\Url;
use Yii;
use yii\filters\AccessControl;
use yii\helpers\Html;
use yii\web\Response;
use yii\widgets\ActiveForm;

class PaymentController extends MainController
{

    /**
     * @var Zibal
     */
    private $paymentGateway;

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['buy'],
                'rules' => [
                    [
                        'actions' => ['buy', 'address-list'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],

        ];
    }

    public function beforeAction($action)
    {
        $this->enableCsrfValidation = ($action->id !== "delete"); // <-- here
        $this->paymentGateway = new Zibal();
        return parent::beforeAction($action);
    }

    public function actionGo($id){
        $factor = Factor::find()
            ->andWhere(['id' => $id])
            ->andWhere(['user_id' => Yii::$app->user->getId()])
            ->one();
        if(!empty($factor)){
            $this->paymentGateway->setCallBackUrl(\yii\helpers\Url::to(['payment/callback', 'factor_id' => $id], 'https'));
            $request = $this->paymentGateway->request($factor->price,'Test Payment description',null,null,['factory_id'=>$id,'time'=>time()]);
            if($request)
            {
                return $this->redirect($this->paymentGateway->getRequestUrl());
            }else{
                echo $this->paymentGateway->getError();
            }
        }
    }

    public function actionCallback($factor_id){

        $factor = Factor::find()
            ->andWhere(['id' => $factor_id])
            ->andWhere(['user_id' => Yii::$app->user->getId()])
            ->one();

        if(!empty($factor) && $factor->status != Factor::STATUS_COMPLETED){
            try{
                if($this->paymentGateway->verify(Yii::$app->request->get('trackId'), $factor->price)) {
                    $factor->status = Factor::STATUS_COMPLETED;
                    $factor->save();
                    $rfid = $this->paymentGateway->getRefId();
                    try{
                        EventManager::RunEvent(EventManager::EVENT_COMPLETE_BUY);
                    }catch (\Exception $exception){

                    }
                    return $this->render('success');
                }else{
                    return $this->render('failed');
                }
            }catch (\Exception $e){
                Yii::error('Exception: ' . $e->getMessage(), 'payment\callback');
            }
        }else{
            return $this->render('failed');
        }
    }

}