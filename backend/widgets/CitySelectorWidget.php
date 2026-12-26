<?php

namespace backend\widgets;

use common\models\general\Slider;
use common\models\general\SliderItems;
use common\models\product\Product;
use common\models\User;
use Yii;
use common\components\Widget;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use common\models\general\City;

class CitySelectorWidget extends Widget
{
    public $form;
    public $model;
    public $attribute;
    public $options = [];

    public function run()
    {
        $productURL = Url::to(['property/get-city']);
        $data = ArrayHelper::map(City::find()->andWhere(['id' => $this->model->{$this->attribute}])->all(), 'id', 'name');

        return $this->render('ajax-select2-widget', [
            'form' => $this->form,
            'model' => $this->model,
            'attribute' => $this->attribute,
            'url' => $productURL,
            'data' => $data,
            'options' => $this->options
        ]);
    }

}

?>