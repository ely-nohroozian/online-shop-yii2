<?php

use yii\helpers\Html;
use themes\adminlte\template\Html as TemplateHTML;

/* @var $this yii\web\View */
/* @var $model common\models\product\ProductBestSale */

$this->title = 'Update Product Best Sale: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Product Best Sales', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>

<?= TemplateHTML::Card( $this->render('_form', [
    'model' => $model,
])) ?>

