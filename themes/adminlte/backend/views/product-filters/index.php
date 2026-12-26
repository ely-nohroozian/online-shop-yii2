<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;

/* @var $this yii\web\View */
/* @var $searchModel common\models\product\ProductFiltersSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Product Filters');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-filters-index">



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
                Html::a(Yii::t('app', 'Create Product Filters'), ['create'], ['class' => 'btn btn-success'])
            ]
        ]
    ]); ?>


</div>
