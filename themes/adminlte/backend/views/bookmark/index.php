<?php

use yii\helpers\Html;
use yii\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;


/* @var $this yii\web\View */
/* @var $searchModel common\models\product\ProductBookmarkSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Product Bookmarks';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-bookmark-index">



    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'user_id',
            'product_id',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]), $this->title,
    [
        'head' =>
        [
            'tools' => [
                Html::a('Create Product Bookmark', ['create'], ['class' => 'btn btn-success'])
            ]
        ]
    ]); ?>


</div>
