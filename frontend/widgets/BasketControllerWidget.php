<?php

namespace frontend\widgets;

use common\models\general\Slider;
use common\models\general\SliderItems;
use Yii;
use common\components\Widget;


class BasketControllerWidget extends Widget
{
    public function run()
    {

        return $this->render('basket-controller');

    }

}
