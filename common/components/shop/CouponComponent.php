<?php

namespace common\components\shop;

use common\models\buy\Cart;
use common\models\buy\Coupon;
use common\models\buy\Factor;
use common\models\buy\OnSale;
use Yii;

class CouponComponent
{

    protected $_couponDetail;
    /**
     * @var Factor
     */
    protected $_factor;
    protected $_message;
    protected $_totalDiscount;

    public function __construct($factor, $coupon)
    {
        $this->_factor = $factor;
        $this->_couponDetail = Coupon::findOne(['code' => $coupon, 'status' => Coupon::STATUS_ACTIVATE]);
    }

    public function check()
    {
        $selectedCartIds = [];
        $msg = "";
        $status = true;


        if (empty($this->_factor)) {
            $this->_message = "فاکتور خالیست  ";
            return false;
        }

        if (empty($this->_couponDetail)) {
            $this->_message = "کد تخفیف نامعتبر";
            return false;
        } else {
            if (!is_null($this->_couponDetail->usage_limit_per_user)) {
                $count = $this->UsageByUser();
                if ($count > $this->_couponDetail->usage_limit_per_user) {
                    $this->_message = "تعداد استفاده بیشتر از حد مجاز است";
                    return false;

                }
            }

            if (!is_null($this->_couponDetail->usage_limit)) {
                $count = $this->UsageByAll();
                if ($count > $this->_couponDetail->usage_limit) {
                    $this->_message = "تعداد استفاده بیشتر از حد مجاز است";
                    return false;

                }
            }


            if ($this->_couponDetail->expired_at < time()) {
                $msg = "تاریخ انقضا کد فرا رسیده است";
                $this->_message = $msg;
                return false;


            }
            if ($this->_couponDetail->started_at > time()) {
                $msg = "زمان شروع از تخفیف نرسیده است";
                $this->_message = $msg;
                return false;

            }

            $couponUsers = $this->getCouponUsers();

            if (count($couponUsers) > 1) {
                if (!in_array(Yii::$app->user->getId(), $couponUsers)) {
                    $msg = "کد تخفیف نامعتبر";
                    $this->_message = $msg;
                    return false;

                }
            }

            if ($this->_couponDetail->exclude_sale_items) {
                if ($this->isOnSale()) {
                    $msg = "سبد خرید شامل کالای حراجی است و کدکوپن اعمال نشد";
                    $this->_message = $msg;
                    return false;

                }
            }

            if ($this->_couponDetail->first_buy) {
                if ($this->isFirstBuy()) {
                    $msg = "کد وارد شده تنها منحصر به خرید اول می باشد";
                    $this->_message = $msg;
                    return false;

                }
            }

            if (!is_null($this->_couponDetail->minimum_amount)) {
                if ($this->_factor->price < $this->_couponDetail->minimum_amount) {
                    $msg = "سفارش شما کمتر از " . $this->_couponDetail->minimum_amount . " تومان  می باشد";
                    $this->_message = $msg;
                    return false;

                }
            }

            if (!is_null($this->_couponDetail->maximum_amount)) {
                if ($this->_factor->price > $this->_couponDetail->maximum_amount) {
                    $msg = "سفارش شما بیشتر از " . $this->_couponDetail->maximum_amount . " تومان  می باشد";
                    $this->_message = $msg;
                    return false;

                }
            }


            // Exclusive Product
            $couponProductsExclude = $this->getExcludeCouponProducts();
            $factorProducts = self::getFactorProducts();
            if (!empty($couponProductsExclude) && !empty($factorProducts)) {
                if (!empty(array_intersect($couponProductsExclude, $factorProducts))) {

                    $msg = "یکی از مخصولات شامل تخفیف نمیباشد ";
                    $this->_message = $msg;
                    return false;

                }
            }


            // nemidoonam in ghesmate vase chie
            // check coupon products
//            $couponProducts = self::getCouponProducts();
//
//
//            if (!empty($couponProducts) && !empty($factorProducts)) {
//                foreach ($factorProducts as $productId) {
//                    if (in_array($productId, $couponProducts) && !in_array($productId, $couponProductsExclude)) {
//                        $selectedCartIds[] = $productId;
//                    }
//                }
//            }


            // Exclusive Category
            $couponCatsExclude = self::getExcludeCouponCategories();
            /**
             * @todo : ba avaz shodane category_id be jadval in ghesmat dobare check beshe . 1401-03-28
             */
            $factorCategories = self::getFactorCategories();
            if (!empty($couponCatsExclude) && !empty($factorCategories)) {
                if (!empty(array_intersect($couponCatsExclude, $factorCategories))) {
                    $status = false;
                    $msg = "این گروه از محصولات  شامل تخفیف نمیباشد ";

                }
            }

//            // check coupon categories
//            $couponCats = self::getCouponCategories();
//            $couponCatsExclude = self::getExcludeCouponCategories();
//
//            $factorCategories = self::getFactorCategories();
//            if (!empty($couponCats)) {
//                if (!empty($factorCategories)) {
//                    foreach ($factorCategories as $catId) {
//                        if (in_array($catId, $couponCats)) {
//                            if (!in_array($catId, $couponCatsExclude)) {
//                                $selectedCartIds[] = array_search($catId, self::$currentCarts);
//                            }
//                        }
//                    }
//                }
//            }

            // check coupon users
            if (count($couponUsers) > 1) {
                if (!in_array(Yii::$app->user->getId(), $couponUsers)) {
                    $status = false;
                    $msg = "کد مخصوص شناسه کاربری شما نیست";

                }
            }
            //Calculate based on discount type


            // Apply Coupon
            if ($this->applyCoupon($this->_couponDetail->discount_type)) {
                $status = true;
                $msg = "تخفیف اعمال شد";
                return ['status' => $status, 'message' => $msg];
            }
            return ['status' => false, 'message' => 'مشکل در اعمال تخفیف'];

            if ($this->_couponDetail->discount_type == Coupon::TYPE_FIXED_CART) {
                self::calculateFactorDiscount($this->_factor->id);
                $status = true;
                $msg = "تخفیف اعمال شد";
                return ['status' => $status, 'message' => $msg];

            } else {
                if (empty($selectedCartIds)) {
                    foreach ($selectedCartIds as $cartId) {
                        self::calculateProductDiscount($cartId);
                    }
                    $status = true;
                    $msg = "تخفیف اعمال شد";
                    return ['status' => $status, 'message' => $msg];
                }
            }


        }
    }


    public function UsageByUser()
    {
        return $this->checkCouponUsage('me');
    }

    public function UsageByAll()
    {
        return $this->checkCouponUsage('all');
    }

    public function getDiscountAmount()
    {
        return $this->_totalDiscount;
    }

    private function checkCouponUsage($user = 'all')
    {
        $query = Factor::find()
            ->andWhere(['status' => Factor::STATUS_COMPLETED])
            ->andWhere(['coupon_id' => $this->_couponDetail->id]);

        if ($user == 'me') {
            $query->andWhere(['user_id' => Yii::$app->user->getId()]);
        }

        return $query->count();
    }

    public function calculateProductDiscount($cartId)
    {
        $cart = Cart::findOne(['id' => $cartId]);
        $discountAmount = $cart->price - ($this->_couponDetail->discount_type == coupon::TYPE_PERCENT ? (($this->_couponDetail->amount * $this->_couponDetail->amount) / 100) : $this->_couponDetail->amount);
        $cart->discounted_price = $discountAmount;
        if (!$cart->save()) {
            var_dump($cart->getErrors());
        }
        ////////////////////////////// update price factor ro ham bezanam;
    }

    protected function resetCoupon()
    {
        $this->_factor->discounted_price = 0;
        if(!$this->_factor->save()){
            var_dump($this->_factor);
        }
        $carts = $this->_factor->carts;
        foreach ($carts as $cart) {
            $cart->discounted_price = 0;
            $cart->save();
        }
    }

    protected function applyCoupon($type)
    {
        $this->resetCoupon();
        switch ($type) {
            case Coupon::TYPE_FIXED_CART:
                $this->_totalDiscount = $this->_couponDetail->amount;
                $this->_factor->discounted_price = $this->_couponDetail->amount;
                $this->_factor->save();
                break;
            case Coupon::TYPE_FIXED_PRODUCT:
                $couponProduct = $this->getCouponProducts();
                $carts = $this->_factor->carts;
                foreach ($carts as $cart) {
                    if (in_array($cart->product_id, $couponProduct)) {
                        $this->_totalDiscount += $this->_couponDetail->amount;
                        $cart->discounted_price = $this->_couponDetail->amount;
                        $cart->save();
                    }
                }
                break;
            case Coupon::TYPE_PERCENT:
                $this->_totalDiscount = ($this->_factor->price * $this->_couponDetail->amount) / 100;
                $this->_factor->discounted_price = ($this->_factor->price * $this->_couponDetail->amount) / 100;
                $this->_factor->save();
                break;
        }
        return true;
    }

    protected function isOnSale()
    {
        $onSales = OnSale::find()
            ->where(['status' => OnSale::STATUS_ACTIVATE])
            ->andWhere(['<=', 'started_at', time()])
            ->andWhere(['>=', 'expired_at', time()])
            ->all();
        if (!empty($onSales)) {
            $factorProductsIds = [];
            $factorProducts = $this->_factor->getProducts()->all();
            if (!empty($factorProducts)) {
                foreach ($factorProducts as $pf) {
                    $factorProductsIds[] = $pf->id;
                }
            }

            foreach ($onSales as $onSale) {
                $onsaleProductsIds = [];
                $onsaleProducts = $onSale->getOnSaleProducts()->all();
                if (!empty($onsaleProducts)) {
                    foreach ($onsaleProducts as $p) {
                        $onsaleProductsIds[] = $p->product_id;
                    }
                }

                if (empty(array_intersect($onsaleProductsIds, $factorProductsIds))) {
                    return true;
                }
            }
            return false;
        } else {
            return false;
        }


    }


    protected function getFactorProducts()
    {
        $carts = $this->_factor->getCarts()->indexBy(['product_id'])->all();
        return array_keys($carts);
    }

    protected function getFactorCategories()
    {
        $carts = Cart::find()->where(['factor_id' => $this->_factor->id])->indexBy(['id'])->all();
        $data = [];
        if (!empty($carts)) {
            foreach ($carts as $key => $value) {
                //$data[$key] = $value->product->getCategory_id();
                $productCategoires = $value->product->getCategory_id();
                if(is_array($productCategoires)){
                    $data = array_merge($data,  $productCategoires);
                }

            }

        }
        return $data;
    }

    protected function isFirstBuy()
    {
        $factor = Factor::findOne(['user_id' => Yii::$app->user->getId(), 'status' => Factor::STATUS_COMPLETED]);
        if (empty($factor)) {
            return false;
        } else {
            return true;
        }
    }

    protected function getCouponProducts()
    {
        return explode(",", json_decode($this->_couponDetail->products, 1));
    }

    protected function getExcludeCouponProducts()
    {
        return explode(",", json_decode($this->_couponDetail->exclude_products, 1));
    }

    protected function getCouponCategories()
    {
        return explode(",", json_decode($this->_couponDetail->categories, 1));
    }

    protected function getExcludeCouponCategories()
    {
        return explode(",", json_decode($this->_couponDetail->exclude_categories, 1));
    }

    protected function getCouponUsers()
    {
        return explode(",", json_decode($this->_couponDetail->users, 1));
    }


    public function getMessage()
    {
        return $this->_message;
    }
}
