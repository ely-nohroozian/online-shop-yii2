<?php

use themes\adminlte\template\Html as TemplateHTML;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\product\ProductOnSale */

$this->title = 'Update Product On Sale: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Product On Sales', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>

<?= TemplateHTML::Card( $this->render('_form', [
    'model' => $model,
])) ?>