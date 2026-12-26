<?php

namespace frontend\widgets;

use common\models\general\Slider;
use common\models\general\SliderItems;
use Yii;
use common\components\Widget;


class MenuWidget extends Widget
{
    public function run()
    {

        return $this->render('menu');

    }

}
