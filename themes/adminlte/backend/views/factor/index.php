<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;

/* @var $this yii\web\View */
/* @var $searchModel common\models\buy\FactorSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Factors');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="factor-index">


    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'status',
                'value' => function ($model) {
                    /**
                     * @var $model \common\models\buy\Factor
                     */
                    return $model->getStatuses()[$model->status];
                }
            ],
            [
                'attribute' => 'user_id',
                'value' => function ($model) {

                    return "".(empty($model->user)?"-":$model->user->name);
                }
            ],
            'price',
            'discounted_price',
            //'delivery_price',
            //'created_at',
            //'updated_at',
            //'shop_id',
            //'payment_type',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]), $this->title,
        [
            'head' =>
                [
                    'tools' => [
                        Html::a(Yii::t('app', 'Create Factor'), ['create'], ['class' => 'btn btn-success'])
                    ]
                ]
        ]); ?>


</div>
