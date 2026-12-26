<?php

use yii\helpers\Html;
use yii\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;

/* @var $this yii\web\View */
/* @var $searchModel common\models\general\BannerSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Banners');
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

                'title',
                [
                    'attribute' => 'start_date',
                    'value' => function ($model) {
                        return Yii::$app->jdate->date('Y-m-d', $model->start_date);
                    }
                ],
                [
                    'attribute' => 'end_date',
                    'value' => function ($model) {
                        return Yii::$app->jdate->date('Y-m-d', $model->end_date);

                    }
                ],
                'active',
                //'position',
                //'url:url',
                //'collection_id',

                ['class' => 'yii\grid\ActionColumn'],
            ],
        ]), $this->title,
            [
                'head' =>
                    [
                        'tools' => [
                            Html::a("ایجاد  بنر", ['create'], ['class' => 'btn btn-success'])
                        ]
                    ]]); ?>


    </div>
</div>
