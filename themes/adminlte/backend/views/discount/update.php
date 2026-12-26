<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\product\Discount */

$this->title = 'ویرایش تخفیف: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'تخفیف ها', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="row wrapper border-bottom white-bg page-heading">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
