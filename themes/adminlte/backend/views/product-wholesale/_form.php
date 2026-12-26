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
        $model->phone = $model->user->mobile;
        $model->name = $model->user->name;
    }
    ?>


    <?= $form->field($model, 'name')->textInput(['rows' => 6]) ?>
    <?= $form->field($model, 'phone')->textInput(['rows' => 6]) ?>
    <?= $form->field($model, 'status')->checkbox(['rows' => 6]) ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
