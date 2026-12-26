<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel common\models\buy\DeliverySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Deliveries');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="delivery-index">


    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
//        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'factor.user.name',
            [
                'attribute' => 'created_at',
                'value' => function ($model) {
                    return Yii::$app->jdate->date('Y/m/d', $model->created_at);
                }
            ],
            [
                'attribute' => 'status',
                'value' => function ($model) {
                    return $model->statusTitle;
                }
            ],


            [
                'class' => 'yii\grid\ActionColumn',
                'visibleButtons' => [
                    'view' => function ($model, $key, $index) {
                        return $index == 0;
                    },
                    'delete' => function ($model, $key, $index) {
                        return $index == 0;
                    },
                    'update' => function ($model, $key, $index) {
                        return $index == 0;
                    }
                ],
                'template' => "{update} {delete}",

            ],
        ],
    ]), $this->title,
        [
            'head' =>
                [
                    'tools' => [
                    ]
                ]
        ]); ?>


</div>
