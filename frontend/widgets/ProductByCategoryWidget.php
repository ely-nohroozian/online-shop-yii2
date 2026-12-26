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


class  ProductByCategoryWidget extends ProductCardListWidget
{

    protected $title = "جدیدترین ها";
    protected $id = "newProductSlider";
    public $category_id = 0;


    protected function getItems()
    {
        $this->id = "slider_category_".$this->category_id;

        $items = Product::find()
            ->andWhere(['shop_id' => Yii::$app->shop->getId()])
            ->andWhere(['status' => Product::STATUS_ACTIVATE])
            ->inCategory($this->category_id)
            ->orderBy(['id' => SORT_DESC])
            ->limit(12)
//            ->createCommand()->getRawSql();
            ->all();

        return $items;
    }
}