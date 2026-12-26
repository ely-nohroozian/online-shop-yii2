<?php

use yii\helpers\Html;
use themes\adminlte\template\Html as TemplateHTML;

/* @var $this yii\web\View */
/* @var $model common\models\product\ProductRequested */

$this->title = Yii::t('app', 'Create Product Requested');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Product Requesteds'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


    <?= TemplateHTML::Card( $this->render('_form', [
        'model' => $model,
    ])) ?>

