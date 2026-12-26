<?php

use yii\helpers\Html;
use yii\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;


/* @var $this yii\web\View */
/* @var $searchModel common\models\product\ProductBestScoreSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Product Chargeable';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-best-score-index">



    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= HtmlTemplate::Card(\kartik\grid\GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'product_id',
                'value' => function ($model) {
                    if($model->product)
                        return $model->product->name;
                    return "";
                }
            ],
            [
                'attribute' => 'charge_percent',
                'class' => 'kartik\grid\EditableColumn',
                'headerOptions' => ['class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center'],
                'editableOptions' => function ($model, $key, $index) {
                    return [
                        'formOptions' => ['action' => ['product-chargeable/edit-percent']],
                        'header' => 'Name',
                        'size' => 'md',
                        'asPopover' => false,

                    ];
                }
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]), $this->title,
        [
            'head' =>
                [
                    'tools' => [
                        Html::a(Yii::t('app', 'Add'), ['create'], ['class' => 'btn btn-success'])

                    ]
                ]
        ]); ?>

</div>
