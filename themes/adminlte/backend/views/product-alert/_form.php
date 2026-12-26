<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use \kartik\select2\Select2;
use \yii\web\JsExpression;
use yii\helpers\Url;
use \backend\widgets\ProductSelectorWidget;
use \backend\widgets\UserSelectorWidget;

/* @var $this yii\web\View */
/* @var $model common\models\user\product\Alert */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="alert-form">

    <?php $form = ActiveForm::begin(); ?>


    <?= UserSelectorWidget::widget([
        'form' => $form,
        'model' => $model,
        'attribute' => 'user_id',
    ]); ?>

    <?= ProductSelectorWidget::widget([
        'form' => $form,
        'model' => $model,
        'attribute' => 'product_id',
    ]); ?>

    <?= $form->field($model, 'active')->checkbox() ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
