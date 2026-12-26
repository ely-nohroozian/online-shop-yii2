<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\product\Discount */

$this->title = 'تعریف تخفیف';
$this->params['breadcrumbs'][] = ['label' => 'Discounts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row wrapper border-bottom white-bg page-heading">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
