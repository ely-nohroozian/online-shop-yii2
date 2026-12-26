<?php

use yii\helpers\Html;
use themes\adminlte\template\Html as TemplateHTML;

/* @var $this yii\web\View */
/* @var $model common\models\property\PropertyCategory */

$this->title = Yii::t('app', 'Update Property Category: {name}', [
    'name' => $model->name,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Property Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>

<?= TemplateHTML::Card( $this->render('_form', [
    'model' => $model,
])) ?>

