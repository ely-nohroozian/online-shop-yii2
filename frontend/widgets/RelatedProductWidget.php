<?php

namespace frontend\widgets;

use common\components\shop\RelatedProduct;
use common\models\buy\Cart;
use common\models\buy\Factor;
use common\models\general\Slider;
use common\models\general\SliderItems;
use common\models\product\Product;
use common\models\product\ProductBestSale;
use Yii;
use yii\db\Expression;


class  RelatedProductWidget extends ProductCardListWidget
{

    const BY_PURCHASED = 1;
    const BY_CATEGORY = 2;
    const BY_RELATED_MODEL = 3;

    protected $title = "محصولات مرتبط";

    public $count = 10;
    public $product_id = null;
    public $by = null;

    protected function getItems()
    {
        $related = new RelatedProduct($this->product_id);
        if(empty($this->by)){
            $this->by = self::BY_RELATED_MODEL;
        }

        switch ($this->by){
            case self::BY_RELATED_MODEL:
                $items = $related->byRelatedModel();
                break;
            case self::BY_CATEGORY:
                $items = $related->byCategory();
                break;
            case self::BY_PURCHASED:
                $items = $related->byPurchased();
                break;
        }
        return Product::find()->andWhere(['in', 'id', $items])->limit($this->count)->all();
    }
}