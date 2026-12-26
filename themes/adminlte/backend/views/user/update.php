<?php

use yii\helpers\Html;
use themes\adminlte\template\Html as TemplateHTML;


/* @var $this yii\web\View */
/* @var $model common\models\User */

$this->title = 'Update User: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';

?>

<div class="row">
    <div class="col-md-<?= ($model->isNewRecord ? '12' : '9' )?>">
        <?php
        echo TemplateHTML::Card( $this->render('_form', [
            'model' => $model,
        ]));
        ?>
    </div>
    <?php
    if(!$model->isNewRecord){ ?>
    <div class="col-md-3">
        <?= TemplateHTML::Card( $this->render('_form/toolbox', [
            'model' => $model,
        ]));?>
    </div>
   <?php }
    ?>

</div>






