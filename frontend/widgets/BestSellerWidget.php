<?php

namespace frontend\widgets;

use common\models\buy\Cart;
use common\models\buy\Factor;
use common\models\general\Slider;
use common\models\general\SliderItems;
use common\models\product\Product;
use common\models\product\ProductBestSale;
use Yii;
use yii\db\Expression;


class  BestSellerWidget extends ProductCardListWidget
{

    protected $title = "پر فروش ترین ها";

    public $count = 10;

    protected function getItems()
    {

        /*
        $bestSellers = Factor::find()
            ->select(
                [
                    Product::tableName() . '.id',
                    new Expression('count(' . Product::tableName() . '.id) as cnt')
                ]
            )
            ->joinWith('carts')
            ->innerJoin(Product::tableName(), 'cart.product_id=product.id')
            ->andWhere([Factor::tableName() . '.status' => Factor::STATUS_COMPLETED])
            ->andWhere([Product::tableName() . '.shop_id' => Yii::$app->shop->getId()])
            ->groupBy(Product::tableName() . '.id')
            ->orderBy(['cnt' => SORT_DESC])
            ->asArray()
            ->limit(12)
            ->all();


        $ids = [];
        foreach ($bestSellers as $best) {
            $ids[] = $best['id'];
        }
        */
        $items = Product::find()
            ->innerJoin(ProductBestSale::tableName(), ProductBestSale::tableName().'.product_id = ' .Product::tableName().'.id')
            ->orderBy('order  desc')
            ->limit($this->count)
            ->all();

        return $items;
    }
}
