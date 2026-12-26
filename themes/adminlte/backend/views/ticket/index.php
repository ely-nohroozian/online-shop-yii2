<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\BaseUrl;

/* @var $this yii\web\View */
/* @var $searchModel \common\models\buy\OnSaleSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'تیکت ها';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-on-sale-index">

    <h1><?= Html::encode($this->title) ?></h1>


    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'type',
                'value' => function ($model) {
                    return $model->TypesName;
                },
                'filter' => $searchModel->getTypes(),
            ],
            [
                'attribute' => 'created_at',
                'value' => function ($model) {
                    return Yii::$app->jdate->date("Y/m/d", $model->created_at);
                }
            ],
            [
                'attribute' => 'status',
                'value' => function ($model) {
                    return $model->statusName;
                },
                'filter' => $searchModel->getStatuses(),
            ],
            [
                'attribute' => 'user_id',
                'value' => function ($model) {
                    return $model->user->mobile;
                },

            ],

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view}',
                'contentOptions' => ['style' => 'width :120px;'],
                'buttons' => [
                    'view' => function ($url, $model) {
                        return Html::a('<span class="btn btn-success btn-xs"><i class="fa fa-eye"></i></span>', $url, [
                            'title' => 'نمایش جزئیات',
                        ]);
                    },


                ],
                'urlCreator' => function ($action, $model, $key, $index) {
                    switch ($action) {
                        case 'view':
                            return BaseUrl::toRoute(['view', 'id' => $model->id]);
                            break;

                    }
                }
            ],
        ],
    ]); ?>


</div>
