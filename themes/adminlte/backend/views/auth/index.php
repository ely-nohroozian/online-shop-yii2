<?php

use themes\adminlte\template\Html as HtmlTemplate;
use yii\helpers\BaseUrl;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\group\GroupSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Groups';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="group-index">



    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'title',
            [
                'attribute' => 'status',
                'value' => function ($model) {
                    return $model->statusName;
                },
                'filter' => $searchModel->getStatuses(),
            ],

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{update} {delete} {rules}',
                'contentOptions' => ['style' => 'width :120px;'],
                'buttons' => [
                    'view' => function ($url, $model) {
                        return Html::a('<span class="btn btn-success btn-sd"><i class="fa fa-eye"></i></span>', $url, [
                            'title' => 'نمایش جزئیات',
                        ]);
                    },
                    'rules' => function ($url, $model) {
                        return Html::a('<span class=""><i class="fa fa-cogs"></i></span>', $url, [
                            'title' => 'نمایش دسترسی ها',
                        ]);
                    },
//                    'update' => function ($url, $model) {
//                        if ($model->id != 0) {
//                            return Html::a('<span class="btn btn-info btn-xs"><i class="fa fa-edit"></i></span>', $url, [
//                                'title' => 'ویرایش',
//                            ]);
//                        }
//
//                    },
//                    'delete' => function ($url, $model) {
//                        return Html::a('<span class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></span>', $url, [
//                            'title' => 'حذف',
//                            'data-pjax' => "0",
//                            'data-confirm' => "آیا اطمینان به حذف این مورد دارید؟",
//                            'data-method' => "post"
//                        ]);
//
//                    },


                ],
                'urlCreator' => function ($action, $model, $key, $index) {
                    switch ($action) {
                        case 'view':
                            return BaseUrl::toRoute(['view', 'id' => $model->id]);
                            break;
                        case 'rules':
                            return BaseUrl::toRoute(['rules', 'id' => $model->id]);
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
                        Html::a(Yii::t('app', 'ایجاد گروه '), ['create'], ['class' => 'btn btn-success'])
                    ]
                ]
        ]);  ?>


</div>
