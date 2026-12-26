<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use kartik\form\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\ticket\Ticket */
/* @var $newMsg common\models\ticket\TicketMessages */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Product On Sales', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="product-on-sale-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'attribute' => 'type',
                'value' => function ($model) {
                    return $model->TypesName;
                },
            ],
            [
                'attribute' => 'created_at',
                'value' => function ($model) {
                    return Yii::$app->jdate->date("y/m/d", $model->created_at);
                }
            ],
            [
                'attribute' => 'status',
                'value' => function ($model) {
                    return $model->statusName;
                },

            ],
            [
                'attribute' => 'user_id',
                'value' => function ($model) {
                    return $model->user->mobile;
                },

            ],
        ],
    ]) ?>

    <?php
    if (!empty($messages)) {
        foreach ($messages as $msg) {

            echo "<span class=".(empty($msg->admin_id) ? "float-right" : "float-left").">".$msg->message."</span>"."<br>";

        }
    }
    ?>


    <div class="ticket-form">

        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($newMsg, 'message')->textarea() ?>

        <div class="form-group">
            <?= Html::submitButton('ارسال پاسخ', ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>

</div>
