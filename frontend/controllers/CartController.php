<?php


namespace frontend\controllers;

use common\components\delivery\postbar\Postbar;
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

class CartController extends MainController
{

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
        return parent::beforeAction($action);
    }

    public function actionAdd()
    {

        $return = false;
        $errorMessage = "";
        \Yii::$app->response->format = Response::FORMAT_JSON;
        $count = 1;
        $postedData = Yii::$app->request->post();
        $propertyValues = [];
        $product = Product::findOne(['id' => $postedData['product_id']]);
        $price = 0;
        if ($product) {
            if (!empty($postedData['property'])) {
                $propertyValues = [];
                foreach ($postedData['property'] as $key => $value) {
                    $propertyValues[] = $value;
                }
            }
            if (!empty($propertyValues)) {
                foreach ($propertyValues as $pv) {
                    $newPrice = PropertyAddedPrice::findOne(['property_assign_id' => $pv]);
                    if ($newPrice) {
                        $price = PropertyAddedPrice::findOne(['property_assign_id' => $pv])->new_price;
                    }
                }
            } else {
                $price = $product->price;
            }

            if (!empty($postedData['count'])) {
                $count = $postedData['count'];
            }

            try {
                $return = BascketComponent::addToCart($product->id, $count, $price, $propertyValues);
            } catch (\Exception $e) {
                $errorMessage = $e->getMessage();
                $return = false;
            }
        }

        if (Yii::$app->request->isAjax) {
            return ['status' => $return, 'message' => $errorMessage];
        } else {
            return $this->redirect(Yii::$app->request->referrer ?: Yii::$app->homeUrl);
        }
    }

    public function actionShow()
    {

        if(Yii::$app->request->isPost){
            $cart = Yii::$app->request->post('Cart');
            $factor = BascketComponent::getFactor();
            $countRequest = $cart['count'];
            foreach ($countRequest as $product_id => $count){
                Cart::updateAll(['count' => $count], ['factor_id' => $factor->id, 'product_id' => $product_id]);
            }
            return $this->redirect(['address-list']);
        }

        $results = BascketComponent::showBascket();
        if ($results) {
            return $this->render('show', compact('results'));
        } else {
            return $this->render('empty');
        }

    }

    public function actionDelete()
    {
        if (Yii::$app->request->isAjax) {
            \Yii::$app->response->format = Response::FORMAT_JSON;
            $cart = Cart::findOne(Yii::$app->request->post('_cartId'));
            $cart->delete();
            return true;
        }
    }

    public function actionSend(){
        $results = BascketComponent::showBascket();
        if ($results) {
            if(Yii::$app->request->isPost){
                return $this->redirect(['buy']);
            }
            return $this->render('send');

        } else {
            return $this->render('empty');
        }

    }

    public function actionAddressList()
    {
        $results = BascketComponent::showBascket();
        if ($results) {
            $one = current($results);
            $delivery = FactorDelivery::find()->andWhere(['factor_id' => $one->factor->id])->one();

            if(Yii::$app->request->isPost && !empty($results)){
                if(empty($delivery)){
                    $delivery = new FactorDelivery();
                    $delivery->factor_id = $one->factor->id;
                }
                $delivery->address_id = (int) Yii::$app->request->post('address');
                if($delivery->save()){
                    return $this->redirect(['buy']);
                }else{
                    Yii::$app->session->setFlash('error', Html::errorSummary($delivery));
                }
            }
            $addresses = Address::find()->where(['user_id' => \Yii::$app->user->getId()])->orderBy(['id' => SORT_DESC])->all();
            return $this->render('addresses', compact('addresses', 'delivery'));
        } else {
            return $this->render('empty');
        }
    }

    public function actionBuy()
    {

        $results = BascketComponent::showBascket();
        if ($results) {

            if(Yii::$app->request->isPost && !empty($results)){
                $one = current($results);
                $factor = $one->factor;
                $factor->payment_type = (int) Yii::$app->request->post('payment_type');
                // Momkene payemnt . peyda beshe
                if($factor->payment_type > 0){
                    $factor->status = $factor::STATUS_TOPAY;
                    if($factor->save()){
                        // Save Price to DB
                        BascketComponent::closeBasket();
                        return $this->redirect(['payment', 'type' => $factor->payment_type]);
                    }else{
                        Yii::$app->session->setFlash('error', Html::errorSummary($factor));
                    }
                }
            }
            return $this->render('buy', compact('results'));
        } else {
            return $this->render('empty');
        }
    }

    public function actionCheckOff($off){
        Yii::$app->response->format = Yii::$app->response::FORMAT_JSON;
        $offResult = BascketComponent::setOffCode($off);
        if($offResult['status']){
            $amount = BascketComponent::totalAmoutWithoutDiscount();
            $delivery = BascketComponent::deliveryAmount();
            $discount = BascketComponent::totalDiscount() ;
            $chargeable = BascketComponent::getChargableAmount() ;
            $total = BascketComponent::mustPayAmount();

            return [
                'status' => 1,
                'factor' => [
                    'off' => ($offResult['data']),
                    'amount' => number_format($amount),
                    'discount' => number_format($discount),
                    'delivery' => $delivery>0?number_format($delivery):0,
                    'total' => number_format($total),
                    'chargeable' => number_format($chargeable)
                ]
            ];

        }else{
            return [
                'status' => 0,
                'message' => $offResult['message'],
            ];
        }
    }

    public function actionPayment($type = Factor::PAYMENT_TYPE_MANUAL){
        $factor = BascketComponent::getToPayFactor();
        if ($factor) {
            return $this->render('payment', compact( 'factor', 'type'));
        }

    }

    public function actionBasketWidget(){
        return BasketControllerWidget::widget();
    }
}