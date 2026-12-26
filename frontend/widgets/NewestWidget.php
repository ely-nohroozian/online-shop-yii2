<?php

namespace frontend\widgets;

use common\models\buy\Cart;
use common\models\buy\Factor;
use common\models\general\Slider;
use common\models\general\SliderItems;
use common\models\product\Product;
use Yii;
use yii\base\Widget;
use yii\db\Expression;


class  NewestWidget extends ProductCardListWidget
{

    protected $title = "جدیدترین ها";
    protected $id = "newProductSlider";

    protected function getItems()
    {

        $items = Product::find()
            ->andWhere(['shop_id' => Yii::$app->shop->getId()])
            ->andWhere(['status' => Product::STATUS_ACTIVATE])
            ->orderBy(['id' => SORT_DESC])
            ->limit(12)
            ->all();

        return $items;
    }
}