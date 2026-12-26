<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\product\DiscountSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'تخفیف ها';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row wrapper border-bottom white-bg page-heading">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('تعریف تحفیف جدید', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'type',
            'isPercentage',
            'created_at',
            'expired_at',
            //'model_id',
            //'amount',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>


</div>
