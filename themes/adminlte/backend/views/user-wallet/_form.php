<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\user\UserWallet */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="user-wallet-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'user_id')->textInput(['disabled' => 'disabled', 'value' => $model->user->name." ".$model->user->family]) ?>

    <?= $form->field($model, 'wallet_amount')->textInput(['disabled' => 'disabled']) ?>



    <?php ActiveForm::end(); ?>

</div>
