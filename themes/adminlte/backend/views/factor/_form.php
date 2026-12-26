<?php

use yii\helpers\Html;
use themes\adminlte\template\Html as TemplateHTML;

/* @var $this yii\web\View */
/* @var $model common\models\buy\Factor */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="factor-form">

    <?= $form->field($model, 'status')->dropDownList($model->getStatuses(), [
        'prompt' => 'وضعیت سفارش'
    ]) ?>
    <?= \backend\widgets\UserSelectorWidget::widget([
        'form' => $form,
        'model' => $model,
        'attribute' => 'user_id'
    ]) ?>


    <div class="row">
        <div class="col-6"><?= $form->field($model, 'price')->textInput() ?></div>
        <div class="col-6">        <?= $form->field($model, 'payment_type')->dropDownList($model->getPaymentTypes(), [
                'prompt' => 'نوع پرداخت'
            ]) ?>
        </div>
    </div>



    <div class="row">
        <div class="col-6"><?= $form->field($model, 'discounted_price')->textInput() ?></div>
    </div>


    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>


</div>
