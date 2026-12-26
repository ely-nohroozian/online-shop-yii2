<?php

use yii\helpers\Html;
use themes\adminlte\template\Html as TemplateHTML;

/* @var $this yii\web\View */
/* @var $model common\models\product\ProductRequested */

$this->title = Yii::t('app', 'Update Product Requested: {name}', [
    'name' => $model->id,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Product Requesteds'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>


<?= TemplateHTML::Card($this->render('_form', [
    'model' => $model,
])) ?>

<?php
if (!$model->isNewRecord) {
    echo TemplateHTML::Card($this->render('gallery', [
        'model' => $model,
    ]), 'گالری تصاویر');
}
?>

