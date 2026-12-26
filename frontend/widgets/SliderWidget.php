<?php

namespace frontend\widgets;

use common\models\general\Slider;
use common\models\general\SliderItems;
use Yii;
use common\components\Widget;


class SliderWidget extends Widget
{
    public function run()
    {

        $slide = Slider::find()->one();
        $items=[];
        if (!empty($slide)) {
            $items = SliderItems::findAll(['slider_id' => $slide->id]);
        }

        return $this->render('slider', [
            'items' => $items,
        ]);

    }

}