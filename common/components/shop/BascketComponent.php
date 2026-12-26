<?php


namespace common\components\shop;

use common\components\JwtComponent;
use common\components\shop\ProductComponent;
use common\models\buy\Cart;
use common\models\buy\Factor;
use common\models\buy\FactorGuestUser;
use common\models\product\Discount;
use common\models\product\DiscountId;
use common\models\product\Product;
use yii\base\Component;
use yii\helpers\Html;
use Yii;

class BascketComponent
{

    static protected $_factor = null;


    static protected $_sessionId = "guestFactorToken";

    public static function getFactor($createIfNotExist = false)
    {
        /*
         * check object factor
         * if its is null it means its the first time factor will be created
         */


        if (self::$_factor == null) {

            // guest
            if (\Yii::$app->user->getIsGuest()) {

//                $factorId = \Yii::$app->session->get(self::$_sessionId);

                $factorId = null;
                $guestId = \Yii::$app->user->getGuestId();

                $guestFactor = FactorGuestUser::findOne(['guest_id' => $guestId]);
                if (!empty($guestFactor)) {
                    $factorId = $guestFactor->factor_id;
                }


                /*
                 * if session is empty we should fill and
                 * create new factor and set this session with factorId
                 */


                if (empty($factorId)) {
                    if (!$createIfNotExist) {
                        return false;
                    }
                    $factor = new Factor();
                    //$factor->user_id = \Yii::$app->user->getId();
                    $factor->shop_id = \Yii::$app->shop->getId();
                    $factor->status = Factor::STATUS_PENDING;

                    if ($factor->save()) {

                        self::$_factor = $factor;
                        $guestFactor = new FactorGuestUser();
                        $guestFactor->guest_id = $guestId;
                        $guestFactor->factor_id = $factor->id;
                        if (!$guestFactor->save()) {
                            var_dump($guestFactor->getErrors());
                            die;
                        }
                    } else {

                        var_dump($factor->getErrors());
                        die;
                        //throw new \Exception(Html::errorSummary($factor));
                    }
                } else {

                    self::$_factor = Factor::findOne(['id' => $factorId, 'status' => Factor::STATUS_PENDING]);
                    /*
                     * if the session is not empty but the factor in database is deleted
                     * we should delete session and re set it and create new facotr
                     */
                    if (empty(self::$_factor)) {
                        FactorGuestUser::deleteAll(['guest_id' => $guestId]);
                        $factor = new Factor();
                        $factor->shop_id = \Yii::$app->shop->getId();
//                        $factor->user_id = \Yii::$app->user->getId();
                        $factor->status = Factor::STATUS_PENDING;
                        if ($factor->save()) {
                            throw new \Exception(Html::errorSummary($factor));
                        }
                        self::$_factor = $factor;
                        $guestFactor = new FactorGuestUser();
                        $guestFactor->guest_id = $guestId;
                        $guestFactor->factor_id = $factor->id;
                        $guestFactor->save();
                    }
                }
                // logined user
            } else {

                self::$_factor = Factor::findOne(['user_id' => \Yii::$app->user->getId(), 'status' => Factor::STATUS_PENDING]);

                if (empty(self::$_factor)) {
                    $factor = new Factor();
                    $factor->user_id = \Yii::$app->user->getId();
                    $factor->shop_id = \Yii::$app->shop->getId();
                    $factor->status = Factor::STATUS_PENDING;
                    if (!$factor->save()) {
                        throw new \Exception(Html::errorSummary($factor->getErrors()));
                    }
                    self::$_factor = $factor;
                }
            }
        }

        return self::$_factor;

    }

    public static function emptyBasket()
    {

    }

    public static function addToCart($productId, $count, $price, $properties)
    {

        $factor = self::getFactor(true);
        if (empty($factor)) {
            return false;
        }
        $factorId = $factor->id;


        $query = Cart::find()->where(['product_id' => $productId, 'factor_id' => $factorId]);
        if (!empty($properties)) {
            $query->andWhere(['items' => json_encode($properties)]);
        } else {
            $query->andWhere(['items' => null]);
        }
        $cart = $query->one();
        $productComponnent = new ProductComponent(Product::findOne($productId));
        if (empty($cart)) {
            if ($count > 0) {
                $cart = new Cart();
                $cart->product_id = $productId;
                $cart->count = $count;
                $cart->price = $price;
                $cart->factor_id = $factorId;
                $cart->items = (!empty($properties) ? json_encode($properties) : null);
                $cart->discounted_price = $productComponnent->getDiscountedPrice() * $count;
                if ($cart->save()) {
                    if ($cart->count >= 1) {
                        $factor->price = $factor->price + ($cart->price * $count);
                        $factor->save();
                    }
                }
            } else {
                return false;
            }

        } else {
//            $newCount = $cart->count + $count;
            $newCount = $count;
            if ($newCount <= 0) {
                $cart->delete();
                $allCartsCount = Cart::find()->where(['factor_id' => $factor->id])->count();
                if ($allCartsCount < 1) {
                    $factor->delete();
                }

            } else {
//                $cart->count += $count;
                $cart->discounted_price = $productComponnent->getDiscountedPrice() * $count;
                // delete price from factor and  recalculate price
                $priceWithoutThisProduct = $factor->price - ($cart->count * $cart->price);
                $cart->count = $count;
                $cart->save();
//                $factor->price = $factor->price + ($cart->price * $count);
                $factor->price = $priceWithoutThisProduct + ($cart->price * $count);
                $factor->save();
            }
        }
        return true;

    }

    public static function getToPayFactor()
    {
        return Factor::find()
            ->andWhere(['user_id' => \Yii::$app->user->getId()])
            ->andWhere(['status' => Factor::STATUS_TOPAY])
            ->orderBy('id desc')
            ->one();

    }

    public static function showBascket()
    {

        $factor = self::getFactor();
        if (empty($factor)) {
            return false;
        }
        $factorId = $factor->id;

        if (!empty($factorId)) {
            $carts = Cart::findAll(['factor_id' => $factorId]);
            return $carts;
        } else {
            return false;
        }
    }

    public static function CalculateFactor()
    {

    }

    public static function totalAmoutWithoutDiscount()
    {
        $carts = self::showBascket();
        if (!empty($carts)) {
            $amount = 0;
            foreach ($carts as $cart) {
                $amount += $cart->price * $cart->count;
            }
            $factor = self::getFactor();
            $factor->price = $amount;
            $factor->save();
            return $amount;
        }

    }

    public static function mustPayAmount()
    {

        return self::totalAmoutWithoutDiscount()
            + self::deliveryAmount()
            - self::totalDiscount();

    }

    public static function assignUserFactor()
    {
        if (\Yii::$app->session->has(self::$_sessionId)) {
            $factorId = \Yii::$app->session->get(self::$_sessionId);
            $factor = Factor::findOne($factorId);
            $factor->user_id = \Yii::$app->user->getId();
            $factor->save();
        }

    }


    public static function closeBasket()
    {

        $factor = self::getFactor();
        $factor->price = self::totalAmoutWithoutDiscount();
        $factor->discounted_price = self::totalDiscount();
        $factor->save();
    }

    public static function totalDiscount()
    {
        $factor = self::getFactor();
        if($factor){
            $carts = $factor->carts;
            //$discount = (int)$factor->discounted_price;
            $discount = 0;

            if (is_array($carts)) {
                foreach ($carts as $cart) {
                    $discount += (int)$cart->discounted_price * $cart->count;
                }
            }
            return $discount;

        }
        return 0;

//        return DiscountComponent::totalAmoutDiscount(self::getFactor());
    }


    public static function getChargableAmount(){
        $factor = self::getFactor();
        $charge = 0;
        if($factor){
            $carts = $factor->carts;
            if (is_array($carts)) {
                foreach ($carts as $cart) {
                    $productComponent = new ProductComponent($cart->product);
                    if($productComponent->isChargable()){
                        $charge +=  (int) $productComponent->getChargePrice();
                    }
                    $factor->discounted_price += (int)$cart->discounted_price;
                }
            }
        }
        return $charge;
    }
    public static function deliveryAmount()
    {
        /**
         * @todo : get delivery price
         */
        return 0;
    }

    public static function setOffCode($off)
    {
        $coupon = new CouponComponent(self::getFactor(), $off);
        $check = $coupon->check();
        if ($check['status']) {

            return [
                'status' => true,
                'message' => $coupon->getDiscountAmount(),
                'data' => $coupon->getDiscountAmount(),
            ];
        }
        return [
            'status' => false,
            'message' => $check['status']
        ];

    }

}