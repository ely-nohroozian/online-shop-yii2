<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use \backend\widgets\UserSelectorWidget;
use backend\widgets\CitySelectorWidget;
/* @var $this yii\web\View */
/* @var $model common\models\buy\Address */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="address-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-4">
            <?=$form->field($model, 'user_id')->textInput(['maxlength' => true, 'value' => $model->user->name, 'disabled' => true]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'receiver')->textInput(['maxlength' => true]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>
        </div>

    </div>

    <div class="row">
        <div class="col-md-4">
            <?php
            if(!($model->isNewRecord)){
                $model->province = $model->getProvince()->id;
            }
            ?>
            <?= $form->field($model, 'province')->widget(\kartik\select2\Select2::classname(), [
                'data' => \yii\helpers\ArrayHelper::map(\common\models\general\Province::find()->orderBy('name asc')->all(), 'id', 'name'),
                'options' => ['placeholder' => 'انتخاب کنید'],
            ])->label();
            ?>
        </div>
        <div class="col-md-4">

            <?php
            echo $form->field($model, 'city_id')->widget(\kartik\depdrop\DepDrop::classname(), [

                'options' => ['placeholder' => 'انتخاب کنید'],
                'type' => \kartik\depdrop\DepDrop::TYPE_SELECT2,
                'select2Options' => ['pluginOptions' => ['allowClear' => true]],
                'pluginOptions' => [
                    'depends' => ['address-province'],
                    'initialize' => true,
                    'url' => \yii\helpers\Url::to(['address/citylist']),
                    'loadingText' => Yii::t('app', 'Loading'),
                    'params' => ['selectedcity']
                ]
            ])->label();
            ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'postalcode')->textInput(['maxlength' => true]) ?>
        </div>
    </div>




    <?= $form->field($model, 'address')->textarea(['maxlength' => true]) ?>




    <div class="col-md-12" style="height: 300px">
        <?= \backend\widgets\MapWidget::widget([
            'form' => $form,
            'model' => $model,
            'attribute' => 'point',
            'options' => [
                'marker' => [
                    'lat' => 36,
                    'lng' => 52
                ]
            ]
        ]) ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
