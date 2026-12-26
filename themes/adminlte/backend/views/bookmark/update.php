<?php

use yii\helpers\Html;
use themes\adminlte\template\Html as TemplateHTML;

/* @var $this yii\web\View */
/* @var $model common\models\product\ProductBookmark */

$this->title = 'Update Product Bookmark: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Product Bookmarks', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>

<?= TemplateHTML::Card( $this->render('_form', [
    'model' => $model,
])) ?>

