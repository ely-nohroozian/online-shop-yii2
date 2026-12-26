<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\product\ProductBestSale */

$this->title = 'Create Product Best Sale';
$this->params['breadcrumbs'][] = ['label' => 'Product Best Sales', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-best-sale-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
