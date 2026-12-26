<?php

use yii\helpers\Html;
use themes\adminlte\template\Html as TemplateHTML;
/* @var $this yii\web\View */
/* @var $model common\models\Category */

$this->title = Yii::t('app', '{name}', [
    'name' => $model->name,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="category-update">


    <?= TemplateHTML::Card($this->render('_form', [
        'model' => $model,
        'params'=>$params

    ])) ?>

</div>
