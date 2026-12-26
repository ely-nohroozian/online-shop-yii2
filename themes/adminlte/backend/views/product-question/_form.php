<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use \backend\widgets\UserSelectorWidget;
/* @var $this yii\web\View */
/* @var $model common\models\product\ProductQuestions */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="product-questions-form">

    <?php $form = ActiveForm::begin(); ?>

    <?=UserSelectorWidget::widget([
        'form' => $form,
        'model' => $model,
        'attribute' => 'user_id',
    ]);
    ?>

    <?= $form->field($model, 'body')->textarea(['rows' => 6]) ?>



    <?php
    $answers = $model->answers;
    if(!empty($answers)){
        foreach ($answers as  $answer ){
            echo $form->field($model, 'answer['.$answer->id.']')->textarea(['rows' => 6, 'value' => $answer->body]) ;
        }
    }
    echo $form->field($model, 'answer[0]')->textarea(['rows' => 6]) ;
    ?>

    <?= $form->field($model, 'active')->checkbox() ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
