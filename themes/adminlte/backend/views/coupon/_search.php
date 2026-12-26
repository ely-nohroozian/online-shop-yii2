<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\buy\CouponSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="coupon-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'title') ?>

    <?= $form->field($model, 'code') ?>

    <?= $form->field($model, 'description') ?>

    <?= $form->field($model, 'discount_type') ?>

    <?php // echo $form->field($model, 'amount') ?>

    <?php // echo $form->field($model, 'free_delivery') ?>

    <?php // echo $form->field($model, 'started_at') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'expired_at') ?>

    <?php // echo $form->field($model, 'minimum_amount') ?>

    <?php // echo $form->field($model, 'maximum_amount') ?>

    <?php // echo $form->field($model, 'individual_use') ?>

    <?php // echo $form->field($model, 'exclude_sale_items') ?>

    <?php // echo $form->field($model, 'products') ?>

    <?php // echo $form->field($model, 'exclude_products') ?>

    <?php // echo $form->field($model, 'categories') ?>

    <?php // echo $form->field($model, 'exclude_categories') ?>

    <?php // echo $form->field($model, 'users') ?>

    <?php // echo $form->field($model, 'usage_limit') ?>

    <?php // echo $form->field($model, 'usage_limit_per_user') ?>

    <?php // echo $form->field($model, 'status') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
