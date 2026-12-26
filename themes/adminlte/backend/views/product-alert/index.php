<?php

use yii\helpers\Html;
use yii\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;


/* @var $this yii\web\View */
/* @var $searchModel common\models\user\product\AlertSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Alerts');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="alert-index">


    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'user_id',
                'value' => function ($model) {
                    return $model->user->name;
                }
            ],
            [
                'attribute' => 'product_id',
                'value' => function ($model) {
                    return $model->product->name;
                }
            ],
            'product_id',
            [
                'attribute' => 'created_at',
                'value' => function ($model) {
                    return Yii::$app->jdate->date("Y/m/d", $model->created_at);
                }

            ],
            [
                'format' => 'raw',
                'attribute' => 'active',
                'value' => function ($model) {
                    if ($model->active) {
                        return "<i class=\"fas fa-check\" ></i>";
                    }
                    return "<i class=\"fas fa-times\"></i>
";
                }
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]), $this->title,
        [
            'head' =>
                [
                    'tools' => [
//                Html::a(Yii::t('app', 'Create Alert'), ['create'], ['class' => 'btn btn-success'])
                    ]
                ]
        ]); ?>


</div>
