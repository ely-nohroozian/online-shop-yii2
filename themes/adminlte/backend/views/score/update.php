<?php

use yii\helpers\Html;
use themes\adminlte\template\Html as TemplateHTML;

/* @var $this yii\web\View */
/* @var $model common\models\score\ScoreItems */

$this->title = 'Update Score Items: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Score Items', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>

<?= TemplateHTML::Card( $this->render('_form', [
    'model' => $model,
])) ?>

