<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\buy\Coupon */

$this->title = 'ایجاد کوپن';
$this->params['breadcrumbs'][] = ['label' => 'coupons', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="coupon-create">


    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
