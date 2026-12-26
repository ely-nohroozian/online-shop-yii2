<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\product\ProductBestScore */

$this->title = 'Create Product Best Score';
$this->params['breadcrumbs'][] = ['label' => 'Product Best Scores', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-best-score-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
