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

class UserSelectorWidget extends Widget
{
    public $form;
    public $model;
    public $attribute;
    public $options = [];
    public $pluginOptions = [];

    public function run()
    {
        $productURL = Url::to(['property/get-shop-user']);
        $data = ArrayHelper::map(User::find()->andWhere(['id' => $this->model->{$this->attribute}])->all(), 'id', 'name');

        return $this->render('ajax-select2-widget', [
            'form' => $this->form,
            'model' => $this->model,
            'attribute' => $this->attribute,
            'url' => $productURL,
            'data' => $data,
            'options' => $this->options,
            'pluginOptions' => $this->pluginOptions,

        ]);
    }

}

?>