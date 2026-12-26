<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\product\ProductLimitSales */

$this->title = Yii::t('app', 'Create Product Limit Sales');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Product Limit Sales'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-limit-sales-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
