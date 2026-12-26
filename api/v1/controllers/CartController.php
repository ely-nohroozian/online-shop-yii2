<?php

namespace api\v1\controllers;


use common\components\JwtComponent;
use common\components\ReturnStatus;
use common\components\shop\BascketComponent;
use common\components\shop\CouponComponent;
use common\components\shop\DiscountComponent;
use common\components\shop\ProductComponent;
use common\models\buy\Cart;
use common\models\buy\Factor;
use common\models\product\Product;
use common\models\property\ProductPropertyAssign;
use common\models\property\PropertyAddedPrice;
use phpDocumentor\Reflection\Types\Self_;

class CartController extends MainController
{
    protected $loginedActions = ['apply-coupon'];

    public function actionAdd()
    {
        $count = 1;
        if (empty($this->bodyParams['productId'])) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES, ['productId']);
        }

        $product = Product::findOne(['id' => $this->bodyParams['productId']]);

        if (empty($product)) {
            return ReturnStatus::failed(ReturnStatus::NOT_FOUND);
        }
        $price = $product->price;

        if (!empty($this->bodyParams['property'])) {
            $newPrice = PropertyAddedPrice::findOne(['property_assign_id' => $this->bodyParams['property']]);
            if ($newPrice) {
                $price = PropertyAddedPrice::findOne(['property_assign_id' => $this->bodyParams['property']])->new_price;
            } else {
                $price = $product->price;
            }
        }

        if (isset($this->bodyParams['count'])) {
            $count = $this->bodyParams['count'];
        }

        $result = BascketComponent::addToCart($product->id, $count, $price, (!empty($this->bodyParams['property']) ? $this->bodyParams['property'] : null));
        if ($result) {
            return ReturnStatus::success();
        } else {
            return ReturnStatus::failed(ReturnStatus::FAILED);
        }
    }

    public function actionDel()
    {
        if (empty($this->bodyParams['cartId'])) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES, ['cartId']);
        }

        $cart = Cart::findOne($this->bodyParams['cartId']);
        if (!empty($cart)) {
            $cart->delete();
            return ReturnStatus::success();
        } else {
            return ReturnStatus::failed(ReturnStatus::NOT_FOUND);
        }
    }

    public static function getPrice(){
        $factor = BascketComponent::getFactor();
        return [
            'totalAmoutWithoutDiscount' => number_format(BascketComponent::totalAmoutWithoutDiscount()),
            'discount' => number_format(BascketComponent::totalDiscount()),
            'delivery_amount' => number_format(BascketComponent::deliveryAmount()),
            'total' => number_format(BascketComponent::mustPayAmount()),
            'chargeable' => number_format(BascketComponent::getChargableAmount()),
            'factor_id' =>   ($factor)?$factor->id:0,
        ];
    }

    public function actionShow()
    {
        $cartDetails = [];
        $info = [];
        //$properties = [];
        $discount = 0;
        $carts = BascketComponent::showBascket();
        $property = null;
        if (!empty($carts)) {
            foreach ($carts as $cart) {
                $product = new ProductComponent($cart->product);
                $cartDetails[] = $product->getCartSummary($cart);
            };
            $info = array_merge(['cartDetails' => $cartDetails], self::getPrice());
        } else {
            $info = array_merge(['cartDetails' => []], self::getPrice());
        }
        return ReturnStatus::success($info);

    }

    public function actionApplyCoupon(){
        if (empty($this->bodyParams['couponCode']) || empty($this->bodyParams['factorId'])) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES, ['couponCode' , 'factorId']);
        }

        $factor = Factor::find()->where(['id' => $this->bodyParams['factorId'] , 'user_id' => \Yii::$app->user->getId() , 'status' => Factor::STATUS_PENDING])->one();

        if(empty($factor)){
            return ReturnStatus::failed(ReturnStatus::NOT_FOUND);
        }

        $result   = CouponComponent::check($this->bodyParams['couponCode'] ,$this->bodyParams['factorId'] );
        return  ReturnStatus::success($result);

    }



}
