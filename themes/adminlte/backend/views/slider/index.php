<?php

use yii\helpers\Html;
use yii\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;
/* @var $this yii\web\View */
/* @var $searchModel common\models\general\SliderSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'اسلایدرها';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row wrapper border-bottom white-bg page-heading">
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
    <div class="col-12 text-left">
        <?= HtmlTemplate::Card(GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                'id',
                'title',
                [
                    'attribute' => 'status',
                    'value' => function ($model) {
                        return $model->getStatusName();
                    }
                ],
                //'position',

                ['class' => 'yii\grid\ActionColumn',
                    'template' => '{delete} {add} {view}',
                    'buttons' => [
                        'delete' => function ($url, $model) {
                            return Html::a('<span class="btn btn-danger btn-xs"><i class="fa fa-trash "></i></span>', $url, [
                                'title' => 'حذف',
                                'data-pjax' => "0",
                                'data-confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                                'data-method' => "post"
                            ]);
                        },
                        'add' => function ($url, $model) {
                            return Html::a('<span class="btn btn-success btn-xs"><i class="fa fa-plus"></i></span>', $url);
                        },
                        'view' => function ($url, $model) {
                            return Html::a('<span class="btn btn-warning btn-xs"><i class="fa fa-eye"></i></span>', $url);
                        }


                    ],
                    'urlCreator' => function ($action, $model, $key, $index) {
                        switch ($action) {

                            case 'delete':
                                return \yii\helpers\BaseUrl::toRoute(['delete', 'id' => $model->id]);
                                break;
                            case 'add':
                                return \yii\helpers\BaseUrl::toRoute(['add', 'sliderId' => $model->id]);
                                break;
                            case 'view':
                                return \yii\helpers\BaseUrl::toRoute(['view', 'id' => $model->id]);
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
                            Html::a("ایجاد دسته بندی", ['create'], ['class' => 'btn btn-success'])
                        ]
                    ]]); ?>


    </div>
</div>
