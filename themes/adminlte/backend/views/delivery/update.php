<?php

use yii\helpers\Html;
use themes\adminlte\template\Html as TemplateHTML;

/* @var $this yii\web\View */
/* @var $model common\models\buy\Delivery */

$this->title = Yii::t('app', 'Update Delivery: {name}', [
    'name' => $model->id,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Deliveries'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>


<div class="row">
    <div class="col-md-8">
        <?= TemplateHTML::Card( $this->render('_form', [
            'model' => $model,
        ]), 'اطلاعات کلی') ?>
    </div>
    <div class="col-md-4">
        <?= TemplateHTML::Card( $this->render('_form/_actions', [
            'model' => $model,
        ]), 'ابزار ها') ?>

    </div>
</div>
<div class="row">
    <div class="container">
        <?php

        echo TemplateHTML::Card($this->render('_form/products', ['model' => $model->factor]));

        ?>
    </div>
</div>


