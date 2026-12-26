<?php

use themes\adminlte\template\Html as TemplateHTML;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\group\Group */

$this->title = 'Update Group: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Groups', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<?= TemplateHTML::Card($this->render('_form', [
    'model' => $model,
])) ?>
