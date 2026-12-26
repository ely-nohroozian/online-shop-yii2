<?php

use yii\helpers\Html;
use themes\adminlte\template\Html as TemplateHTML;
/* @var $this yii\web\View */
/* @var $model common\models\Category */

$this->title = Yii::t('app', 'Create Category');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>



    <?= TemplateHTML::Card($this->render('_form', [
        'model' => $model,
    ])) ?>

