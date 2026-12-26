<?php

namespace frontend\widgets;

use common\models\general\Slider;
use common\models\general\SliderItems;
use Yii;
use common\components\Widget;


class  ProductCardListWidget extends Widget
{

    const LAYOUT_SLIDER = 1;
    const LAYOUT_BOXED = 2;

    protected $title;
    public $layout = 1;
    public $moreUrl = '';


    protected function getItems()
    {

    }

    public function run()
    {

        switch ($this->layout){
            case self::LAYOUT_BOXED:
                $view = "product-card-box";
                break;
            case self::LAYOUT_SLIDER:
                $view = "product-card-list";
                break;
        }
        return $this->render($view, [
            'items' => $this->getItems(),
            'title' => $this->title,
            'id' => $this->id,
            'moreUrl' => $this->moreUrl,
        ]);

    }

}