<?php

use yii\helpers\Html;
use yii\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;

/* @var $this yii\web\View */
/* @var $searchModel common\models\property\PropertyNameSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'لیست ویژگی ها';
$this->params['breadcrumbs'][] = $this->title;
?>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?php
    echo HtmlTemplate::Card( \kartik\grid\GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'name',
            [
                'attribute' => 'type',
                'value' => function ($model) {
                    if ($model->type == \common\models\property\PropertyName::TYPE_TEXT)
                        return "ویژگی متنی";
                    if ($model->type == \common\models\property\PropertyName::TYPE_SELECTIVE)
                        return "ویژگی انتخابی";
                },


            ],
            'shop.name',

            ['class' => 'yii\grid\ActionColumn',
                'template' => ' {update} {delete}',
                'header' => 'عملیات',
                'buttons' => [
                    'update' => function ($url, $model) {
                        return Html::a('<span class="btn btn-info btn-xs"><i class="fa fa-edit"></i></span>', $url);
                    },

                    'delete' => function ($url, $model) {
                        return Html::a('<span class="btn btn-danger btn-xs"><i class="fa fa-trash "></i></span>', $url, [
                            'title' => 'حذف',
                            'data-pjax' => "0",
                            'data-confirm' => 'ایا از حذف اطمینان دارید؟',
                            'data-method' => "post"
                        ]);
                    },

                ],
                'urlCreator' => function ($action, $model, $key, $index) {
                    switch ($action) {

                        case 'update':
                            return \yii\helpers\BaseUrl::toRoute(['create', 'id' => $model->id]);
                            break;
                        case 'delete':
                            return \yii\helpers\BaseUrl::toRoute(['delete', 'id' => $model->id]);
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
                        Html::a("ایجاد  مشخصه جدید", ['create'], ['class' => 'btn btn-success'])
                    ]
                ]]
    ) ?>


