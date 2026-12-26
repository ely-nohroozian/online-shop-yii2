<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\user\UserWalletLog */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="user-wallet-log-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= \backend\widgets\UserSelectorWidget::widget([
        'form' => $form,
        'model' => $model,
        'attribute' => 'user_id'
    ]) ?>

    <?= $form->field($model, 'type')->textInput() ?>

    <?= $form->field($model, 'amount')->textInput() ?>


    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
