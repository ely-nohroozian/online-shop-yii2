<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use \common\models\product\ProductFiltersProperty;

/* @var $this yii\web\View */
/* @var $model common\models\product\ProductFilters */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="product-filters-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <div class="row">
    <?php
    $oldValue=[];
    $modelProduFitlerPro = new ProductFiltersProperty();
    foreach ($propertyList as $property){
        if(!$model->isNewRecord){
            $oldValue = array_keys(ProductFiltersProperty::find()
                ->select('property_value')
                ->indexBy('property_value')
                ->where(['=', 'filter_id', $model->id])
                ->where(['=', 'property_id', substr($property['name'], 9)])
                ->asArray()
                ->all());
        }
        ?>
        <div class="col-md-6">
            <?= $form->field($modelProduFitlerPro, 'property_id['.$property['name'].'][]')->widget(\kartik\select2\Select2::classname(), [
                'data' => \yii\helpers\ArrayHelper::map($property['values'], 'id', 'title'),
                'options' => [
                    'id' => rand(1,200),
                    'multiple' => 'multiple',
                    'placeholder' => 'انتخاب دسته بندی',
                    'dir' => 'rtl',
                    'value' => $oldValue,
                ],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ])->label($property['title']) ?>
        </div>
        <?php
    }
    ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
