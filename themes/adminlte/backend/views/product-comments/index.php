<?php

use yii\helpers\Html;
use yii\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;


/* @var $this yii\web\View */
/* @var $searchModel common\models\product\ProductCommentsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Product Comments');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-comments-index">


    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'product.name',
            'user.name',
            [
                'attribute' => 'created_at',
                'value' => function ($model) {
                    return Yii::$app->jdate->date("Y/m/d", $model->created_at);
                }

            ],
            [
                'attribute' => 'comment',
                'value' => function ($model) {
                    if (mb_strlen($model->comment) > 50) {
                        mb_substr($model->comment, 0, 50) . "...";
                    }
                    return $model->comment;
                }

            ],
            //'reply_id',
            [
                'format' => 'raw',
                'attribute' => 'active',
                'value' => function ($model) {
                    if ($model->active) {
                        return "<i class=\"fas fa-check\" ></i>";
                    }
                    return "<i class=\"fas fa-times\"></i>";
                }
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]), $this->title,
        [
            'head' =>
                [
                    'tools' => [
                        Html::a(Yii::t('app', 'Create Product Comments'), ['create'], ['class' => 'btn btn-success'])
                    ]
                ]
        ]); ?>


</div>