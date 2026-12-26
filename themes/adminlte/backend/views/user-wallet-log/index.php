<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;

/* @var $this yii\web\View */
/* @var $searchModel common\models\user\UserWalletLogSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'User Wallet Logs');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-wallet-log-index">



    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
\


    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'amount',
            [
                'attribute' => 'created_at',
                'value' => function($model){
                    return Yii::$app->jdate->date("Y-m-d", $model->created_at);
                }
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]), $this->title,
    [
        'head' =>
        [
            'tools' => [
                Html::a(Yii::t('app', 'Create User Wallet Log'), ['create'], ['class' => 'btn btn-success'])
            ]
        ]
    ]); ?>


</div>
