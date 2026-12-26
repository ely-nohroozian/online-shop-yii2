<?php


namespace common\components\shop;

use common\models\product\Discount;
use common\models\product\DiscountId;
use yii\base\Component;

class DiscountComponent
{

    public static $totalDiscountAmount = 0;

    public static function checkDiscount($productId, $mainPrice , $count)
    {

        $discount = Discount::find()
            ->leftJoin(DiscountId::tableName(), 'discount.id=discount_id.discount_id')
            ->where(['shop_id' => \Yii::$app->shop->getId()])
            ->andWhere(['>=', 'expired_at', time()])
            ->andWhere(['type' => Discount::TYPE_PRODUCT])
            ->andWhere(['model_id' => $productId])
            ->one();

        if($discount){
            if($discount->isPercentage){
                $discountAmount = ($discount->amount * $mainPrice)/100;
                self::$totalDiscountAmount += $discountAmount * $count;

               return $newPrice = $mainPrice - $discountAmount;
            }else{
                $discountAmount = $discount->amount;
                self::$totalDiscountAmount += $discountAmount * $count;
                return $newPrice =  $mainPrice - $discountAmount ;
            }

        }
        return false;

    }

    public static function totalAmoutDiscount($factor){
            return self::$totalDiscountAmount ;
    }

}