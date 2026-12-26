<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\product\ProductBestScore */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="product-best-score-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= \backend\widgets\ProductSelectorWidget::widget([
        'form' => $form,
        'model' => $model,
        'attribute' => 'product_id',
    ]); ?>

    <?= $form->field($model, 'charge_percent')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
