<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\buy\Delivery */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="delivery-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'factor_id')->textInput(['disabled' => 'disabled']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'created_at')->textInput(['value' => Yii::$app->jdate->date('Y/m/d ساعت H:i', $model->created_at), 'disabled' => 'disabled']) ?>
        </div>
    </div>
    <div class="row">

        <div class="col-md-6">
            <?= $form->field($model, 'status')->dropDownList($model->getStatusList()) ?>
        </div>
    </div>




    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
