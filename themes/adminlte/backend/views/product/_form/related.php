<?php

use \kartik\select2\Select2;
use yii\web\JsExpression;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use common\models\product\Product;

$productURL = Url::to(['property/get-shop-product']);
$related = new \common\models\product\ProductRelated();
$relatedId = array_keys($model->getRelated()->indexBy('related_id')->all());
$defaultData = ArrayHelper::map(Product::find()->andWhere(['in', 'id', $relatedId])->all(), 'id', 'name');


//$related->related_id = $relatedId;
//var_dump($defaultData, $related->related_id );die;


?>
<div class="row">

    <div class="col-md-12">



        <?= $form->field($related, 'related_id')->widget(Select2::classname(), [
            'data' => $defaultData,
            'options' => [
                'multiple' => 'multiple',
                'placeholder' => 'انتخاب دسته بندی',
                'dir' => 'rtl',
                'value' => array_keys($defaultData),
            ],
            'pluginOptions' => [
                'allowClear' => true
            ],
            'pluginOptions' => [
                'ajax' => [
                    'url' => $productURL,
                    'dataType' => 'json',
                    'data' => new JsExpression('function(params) { return {q:params.term}; }')
                ],
//                'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
//                'templateResult' => new JsExpression('function(data) { return data.name; }'),
//                'templateSelection' => new JsExpression('function (data) { return data.name; }'),
            ],
        ])->label('محصولات مرتبط');
        ?>
    </div>


</div>