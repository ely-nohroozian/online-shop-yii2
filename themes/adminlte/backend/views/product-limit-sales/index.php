<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;

/* @var $this yii\web\View */
/* @var $searchModel common\models\product\ProductLimitSalesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Product Limit Sales');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-limit-sales-index">



    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'title',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]), $this->title,
    [
        'head' =>
        [
            'tools' => [
                Html::a(Yii::t('app', 'Create Product Limit Sales'), ['create'], ['class' => 'btn btn-success'])
            ]
        ]
    ]); ?>


</div>
