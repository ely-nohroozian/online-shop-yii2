<?php

use common\models\buy\Delivery;
use yii\helpers\Html;
use kartik\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel common\models\buy\DeliverySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Deliveries');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="delivery-index">



    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
//        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'factor_id',
            'factor.user.name',
            [
                    'attribute' => 'created_at',
                'value' => function($model){
                    return Yii::$app->jdate->date('Y/m/d', $model->created_at);
                }
            ],
            [
                'attribute' => 'status',
                'value' => function($model){
                    $last = Delivery::find()
                        ->andWhere(['factor_id' => $model->factor_id])
                        ->orderBy('created_at desc')
                        ->one();
                    return $last->statusTitle;
                }
            ],


            [
                'class' => 'yii\grid\ActionColumn',
                'template' => "{view}",
                'urlCreator' => function ( $action,  $model) {
                    if($action == 'view'){
                        return Url::to(['status', 'factor_id' => $model->factor_id]);
                    }
                }
            ],
        ],
    ]), $this->title,
    [
        'head' =>
        [
            'tools' => [
            ]
        ]
    ]); ?>


</div>
