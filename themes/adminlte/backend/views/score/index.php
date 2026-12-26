<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;


/* @var $this yii\web\View */
/* @var $searchModel common\models\score\ScoreItemsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Score Items';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="score-items-index">


    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'key',
            [
                'attribute' => 'value',
                'class' => 'kartik\grid\EditableColumn',
                'headerOptions' => ['class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center'],
                'editableOptions' => function ($model, $key, $index) {
                    return [
                        'formOptions' => ['action' => ['score/edit-value']],
                        'header' => 'Name',
                        'size' => 'md',
                        'asPopover' => false,

                    ];
                }
            ],
            [
                'attribute' => 'expired_at',
                'class' => 'kartik\grid\EditableColumn',
                'headerOptions' => ['class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center'],
                'editableOptions' => function ($model, $key, $index) {
                    return [
                        'formOptions' => ['action' => ['score/edit-expired']],
                        'header' => 'Name',
                        'size' => 'md',
                        'asPopover' => false,

                    ];
                },
                'value' => function ($model) {
                    return (empty($model->expired_at) ? "نامحدود" : $model->expired_at) ;
                }
            ],
            [
                //'class' => 'kartik\grid\EditableColumn',
                'header' => 'نوع',
                'attribute' => 'status',
                'headerOptions' => ['class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center'],
                'pageSummary' => true,


                'value' => function ($model) {
                    return $model->statusName;
                },
                'filter' => $searchModel->getStatuses()
            ],

        ],
    ]), $this->title,
        [

        ]); ?>


</div>
