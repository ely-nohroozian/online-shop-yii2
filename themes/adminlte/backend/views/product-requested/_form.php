<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use \backend\widgets\UserSelectorWidget;
/* @var $this yii\web\View */
/* @var $model common\models\product\ProductRequested */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="product-requested-form">

    <?php $form = ActiveForm::begin(); ?>

    <?=UserSelectorWidget::widget([
        'form' => $form,
        'model' => $model,
        'attribute' => 'user_id',
    ]);
    ?>
    
    <?php
    if(!empty($model->user_id)){
        $model->mobile = $model->user->mobile;
        $model->name = $model->user->name;
    }
    ?>

    <?= $form->field($model, 'product_name')->textInput() ?>
    <?= $form->field($model, 'mobile')->textInput(['rows' => 6]) ?>
    <?= $form->field($model, 'name')->textInput(['rows' => 6]) ?>

    <?= $form->field($model, 'admin_description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'active')->checkbox(['rows' => 6]) ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
