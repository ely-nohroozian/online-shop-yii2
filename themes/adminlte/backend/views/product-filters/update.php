<?php

use yii\helpers\Html;
use themes\adminlte\template\Html as TemplateHTML;

/* @var $this yii\web\View */
/* @var $model common\models\product\ProductFilters */

$this->title = Yii::t('app', 'Update Product Filters: {name}', [
    'name' => $model->title,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Product Filters'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>

<?= TemplateHTML::Card( $this->render('_form', [
    'model' => $model,
    'propertyList' => $propertyList,

])) ?>

