<?php

use themes\adminlte\template\Html as HtmlTemplate;
use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\BaseUrl;

/* @var $this yii\web\View */
/* @var $searchModel common\models\buy\CouponSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'کوپن ها';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="coupon-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'title',
            'code',
            [
                'attribute' => 'discount_type',
                'value' => function ($model) {
                    return $model->getTypeName();
                },
                'filter' => $searchModel->getTypes()
            ],
            [
                'attribute' => 'started_at',
                'value' => function ($model) {
                    return Yii::$app->jdate->date('Y-m-d', $model->started_at);
                }
            ],
            [
                'attribute' => 'expired_at',
                'value' => function ($model) {
                    return Yii::$app->jdate->date('Y-m-d', $model->expired_at);

                }
            ],

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => ' {update} {delete}',
                'contentOptions' => ['style' => 'width :120px;'],
                'buttons' => [
//                    'view' => function ($url, $model) {
//                        return Html::a('<span class="btn btn-success btn-xs"><i class="fa fa-eye"></i></span>', $url, [
//                            'title' => 'نمایش جزئیات',
//                        ]);
//                    },
//                    'update' => function ($url, $model) {
//
//                        return Html::a('<span class="btn btn-info btn-xs"><i class="fa fa-edit"></i></span>', $url, [
//                            'title' => 'ویرایش',
//                        ]);
//
//                    },
//                    'delete' => function ($url, $model) {
//                            return Html::a('<span class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></span>', $url, [
//                                'title' => 'حذف',
//                                'data-pjax' => "0",
//                                'data-confirm' => "آیا اطمینان به حذف این مورد دارید؟",
//                                'data-method' => "post"
//                            ]);
//
//                    },


                ],
                'urlCreator' => function ($action, $model, $key, $index) {
                    switch ($action) {
                        case 'view':
                            return BaseUrl::toRoute(['view', 'id' => $model->id]);
                            break;
                        case 'update':
                            return BaseUrl::toRoute(['update', 'id' => $model->id]);
                            break;
                        case 'delete':
                            return BaseUrl::toRoute(['delete', 'id' => $model->id]);
                            break;

                    }
                }
            ],
        ],
    ]), $this->title,
        [
            'head' =>
                [
                    'tools' => [
                        Html::a(Yii::t('app', 'Create Coupon'), ['create'], ['class' => 'btn btn-success'])
                    ]
                ]
        ]);  ?>


</div>
