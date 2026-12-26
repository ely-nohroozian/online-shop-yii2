<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;

/* @var $this yii\web\View */
/* @var $searchModel common\models\product\ProductQuestionsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Product Questions');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-questions-index">



    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'format' => 'raw',
                'attribute' => 'body.name',
                'value' => function ($model) {
                    return "<a href='".\yii\helpers\Url::to(['index','ProductQuestionsSearch' => ['reply_to' => $model->id]])."'>$model->body</a>";
                }

            ],
            [
                'attribute' => 'product.name',
                'value' => function ($model) {

                    return $model->product->name;
                }

            ],
            [
                'attribute' => 'user.name',
                'value' => function ($model) {
                    if(empty($model->user)){
                        return "مدیر سایت";
                    }
                    return $model->user->name." ".$model->user->family;
                }

            ],
            [
                'attribute' => 'created_at',
                'value' => function ($model) {
                    return Yii::$app->jdate->date("Y/m/d", $model->created_at);
                }

            ],

            //'created_at',
            //'active',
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
                Html::a(Yii::t('app', 'Create Product Questions'), ['create'], ['class' => 'btn btn-success'])
            ]
        ]
    ]); ?>


</div>
