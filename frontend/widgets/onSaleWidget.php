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


class  onSaleWidget extends ProductCardListWidget
{

    protected $title = "پر فروش ترین ها";

    public $count = 10;

    public $id = "offProductSlider";

    protected function getItems()
    {


        $items = Product::find()
            ->isOnSale()
//            ->innerJoin(ProductBestSale::tableName(), ProductBestSale::tableName().'.product_id = ' .Product::tableName().'.id')
            ->orderBy('id  desc')
            ->limit($this->count)
//            ->createCommand()->getRawSql();var_dump($items);die;
            ->all();

        return $items;
    }
}
