<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;


/* @var $this yii\web\View */
/* @var $searchModel common\models\product\ProductBestSaleSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $model \common\models\product\ProductBestSale */

$this->title = 'Product Best Sales';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-best-sale-index">

    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'product_id',
                'value' => function ($model) {
                    return $model->product->name;
                }
            ],
            [
                'attribute' => 'order',
                'class' => 'kartik\grid\EditableColumn',
                'headerOptions' => ['class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center'],
                'editableOptions' => function ($model, $key, $index) {
                    return [
                        'formOptions' => ['action' => ['best-sale/edit-order']],
                        'header' => 'Name',
                        'size' => 'md',
                        'asPopover' => false,

                    ];
                }
            ],

           // ['class' => 'yii\grid\ActionColumn'],
        ],
    ]), $this->title,
        [
            'head' =>
                [
                    'tools' => [
                        Html::a('محاسبه جدید سیستمی', ['calculate'], ['class' => 'btn btn-success'])
                    ]
                ]
        ]); ?>


</div>
