<?php

use yii\helpers\Html;
use themes\adminlte\template\Html as TemplateHTML;

/* @var $this yii\web\View */
/* @var $model common\models\general\Slider */

$this->title = 'ایجاد اسلایدر';
$this->params['breadcrumbs'][] = ['label' => 'اسلایدرها', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


    <?= TemplateHTML::Card($this->render('_form', [
        'model' => $model,
    ])) ?>

