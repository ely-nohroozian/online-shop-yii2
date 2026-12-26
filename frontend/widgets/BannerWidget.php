<?php

namespace frontend\widgets;

use common\models\general\Banner;
use common\models\general\Slider;
use common\models\general\SliderItems;
use Yii;
use common\components\Widget;


class BannerWidget extends Widget
{

    public $position = null;
    public $layout = "h";
    public function run()
    {
        $items = Banner::find()
            ->andWhere(['active' => 1])
            ->andWhere(['position' => $this->position])
            ->andWhere(['<=', 'start_date' , time()])
            ->andWhere(['>=', 'end_date' , time()])
//            ->createCommand()->getRawSql();die($items);
            ->all();
        return $this->render('banner', [
            'items' => $items,
            'position' => $this->position,
            'layout' => $this->layout,
        ]);

    }

}