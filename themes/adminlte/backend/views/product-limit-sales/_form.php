<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use yii\web\JsExpression;
use common\models\Category;
use common\models\product\Product;

/* @var $this yii\web\View */
/* @var $model common\models\product\ProductLimitSales */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="product-limit-sales-form">

    <?php $form = ActiveForm::begin(); ?>


    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'message')->textarea(['maxlength' => true]) ?>

    <?php
    $productURL = \yii\helpers\Url::to(['property/get-shop-product']);
    $related = new \common\models\product\ProductRelated();
    $relatedId = [];//array_keys($model->getRelated()->indexBy('related_id')->all());
    $defaultData = [];// ArrayHelper::map(Product::find()->andWhere(['in', 'id', $relatedId])->all(), 'id', 'name');
    if($model->products){
        $defaultData = $model->products;
        $defaultData = ArrayHelper::map(Product::find()->andWhere(['in', 'id', $defaultData])->all(), 'id', 'name');
    }
    ?>
    <?= $form->field($model, 'products')->widget(Select2::classname(), [
        'data' => $defaultData,
        'options' => [
            'multiple' => 'multiple',
            'placeholder' => 'انتخاب دسته بندی',
            'dir' => 'rtl',
            'value' => array_keys($defaultData),
        ],

        'pluginOptions' => [
            'ajax' => [
                'url' => $productURL,
                'dataType' => 'json',
                'data' => new JsExpression('function(params) { return {q:params.term}; }')
            ],
        ],
    ])->label('محصولات ');
    ?>

    <?php
    $categories = ArrayHelper::map(
        Category::find()
            ->orderBy('name asc')
            ->all()
        , 'id', 'name');
    $categoriesDefaultValue = [];
    if($model->category){
        $categoriesDefaultValue =$model->category;
    }
    ?>

    <?= $form->field($model, 'category')->widget(\kartik\select2\Select2::classname(), [
        'data' => $categories,
        'options' => [
            'multiple' => 'multiple',
            'placeholder' => 'انتخاب دسته بندی',
            'dir' => 'rtl',
            'value' => $categoriesDefaultValue,
        ],
        'pluginOptions' => [
            'allowClear' => true
        ],
    ])->label('دسته بندی') ?>



    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
