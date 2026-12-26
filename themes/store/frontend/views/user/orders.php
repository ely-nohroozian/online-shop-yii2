<?php

use \kartik\grid\GridView;
use \yii\helpers\Url;
use \yii\helpers\Html;
?>
<div class="row">
    <div class="col-12">
        <h1 class="title-tab-content">لیست سفارش ها</h1>
    </div>
    <div class="content-section default">
        <div class="row">
            <div class="col-12">
                <?php
                echo GridView::widget([
                    'dataProvider' => $dataProvider,
                    'columns' => [
                        ['class' => 'yii\grid\SerialColumn'],
                        [
                            'attribute' => 'created_at',
                            'value' => function ($model) {
                                return Yii::$app->jdate->date("Y/m/d", $model->created_at);
                            },
                        ],
                        [
                            'label' => 'quantity',
                            'value' => function ($model) {
                                return count($model->carts);
                            },
                        ],
                        [
                            'attribute' => 'price',
                            'value' => function ($model) {
                                return number_format($model->price - $model->discounted_price);
                            }
                        ],
                        [
                            'attribute' => 'delivery_price',
                            'value' => function ($model) {
                                return number_format($model->delivery_price);
                            }
                        ],
                        [
                            'attribute' => 'status',
                            'value' => function ($model) {
                                return $model->getStatusName();
                            }
                        ],
                        ['class' => 'yii\grid\ActionColumn',
                            'template' => ' {update} {payment}',
                            'header' => 'عملیات',
                            'buttons' => [
                                'update' => function ($url, $model) {
                                    if($model->status != $model::STATUS_COMPLETED){
                                        return Html::a('<span class="btn btn-info btn-xs"> تغییر سفارش</span>', $url);
                                    }
                                },

                                'payment' => function ($url, $model) {
                                    if($model->status != $model::STATUS_COMPLETED){
                                        return Html::a('<span class="btn btn-success btn-xs">پرداخت </span>', $url, [
                                            'data-confirm' => 'ایا از حذف اطمینان دارید؟',
                                            'data-method' => "post"
                                        ]);
                                    }
                                },

                            ],
                            'urlCreator' => function ($action, $model, $key, $index) {
                                switch ($action) {
                                    case 'update':
                                        return  Url::to(['create', 'id' => $model->id]);
                                        break;
                                    case 'payment':
                                        return Url::to(['payment', 'id' => $model->id]);
                                        break;

                                }
                            }
                        ],


                    ],

                ]); ?>
            </div>
        </div>
    </div>

</div>

