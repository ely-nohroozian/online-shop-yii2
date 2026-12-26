<?php

use yii\helpers\Html;
use themes\store\template\Html as TemplateHTML;

/* @var $this yii\web\View */
/* @var $model common\models\buy\Address */

$this->title = Yii::t('app', 'Update Address: {name}', [
    'name' => $model->title,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Addresses'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>

<?= TemplateHTML::Card( $this->render('_form', [
    'model' => $model,
]), 'مدیریت آدرس') ?>

