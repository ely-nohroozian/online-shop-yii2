<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use \kartik\select2\Select2;
use \yii\web\JsExpression;
/* @var $this yii\web\View */
/* @var $model common\models\product\ProductComments */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="product-comments-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php
    if($model->isNewRecord){

        $productURL = Url::to(['property/get-shop-product']);

        echo  $form->field($model, 'product_id')->widget(Select2::classname(), [
            'options' => [
                'placeholder' => 'محصولات مرتبط',
                'dir' => 'rtl',
            ],

            'pluginOptions' => [
                'ajax' => [
                    'url' => $productURL,
                    'dataType' => 'json',
                    'data' => new JsExpression('function(params) { return {q:params.term}; }')
                ],
                'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
                'templateResult' => new JsExpression('function(data) { return data.name; }'),
                'templateSelection' => new JsExpression('function (data) { return data.name; }'),
            ],
        ]);

        $userUrl = Url::to(['property/get-shop-user']);
        echo $form->field($model, 'user_id')->widget(Select2::classname(), [
//            'data' => $defaultData,
            'options' => [
                'placeholder' => 'محصولات مرتبط',
                'dir' => 'rtl',
            ],

            'pluginOptions' => [
                'ajax' => [
                    'url' => $userUrl,
                    'dataType' => 'json',
                    'data' => new JsExpression('function(params) { return {q:params.term}; }')
                ],
                'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
                'templateResult' => new JsExpression('function(data) { return data.name; }'),
                'templateSelection' => new JsExpression('function (data) { return data.name; }'),
            ],
        ]);

    }else{

        //$model->reply
        $form->field($model, 'reply_id')->textInput(['disabled' => 'disabled', 'value' => ''])->label('جواب به :');

        echo $form->field($model, 'product_id')->textInput(['disabled' => 'disabled', 'value' => $model->product->name]);

        echo $form->field($model, 'user_id')->textInput(['disabled' => 'disabled', 'value' => $model->user->name]);
    }

    ?>


    <?= $form->field($model, 'comment')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'active')->checkbox() ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
