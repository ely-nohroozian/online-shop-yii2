<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;

/* @var $this yii\web\View */
/* @var $searchModel common\models\user\UserWalletSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'User Wallets');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-wallet-index">


    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

//            'id',
            [
                'attribute' => 'user_id',
                'value' => function ($model) {
                    return $model->user->name . " " . $model->user->family;
                }
            ],
            'wallet_amount',


            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]), $this->title,
        [
            'head' =>
                [
                    'tools' => [
//                        Html::a(Yii::t('app', 'Create User Wallet'), ['create'], ['class' => 'btn btn-success'])
                    ]
                ]
        ]); ?>


</div>
