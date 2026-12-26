<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\product\ProductOnSale */

$this->title = 'Create Product On Sale';
$this->params['breadcrumbs'][] = ['label' => 'Product On Sales', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-on-sale-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
