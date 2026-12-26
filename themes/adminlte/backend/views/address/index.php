<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;

/* @var $this yii\web\View */
/* @var $searchModel common\models\buy\AddressSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Addresses');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="address-index">


    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'user.username',
                'value' => function ($model) {
                    return $model->user->username;
                }
            ],
            'title',
            'postalcode',
            [
                'attribute' => 'city_id',
                'value' => function ($model) {
                    return $model->city->name;
                }
            ],
            'address',

            //'user_id',
            //'phone',
            //'receiver',
            //'point',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]), $this->title,
        [
            'head' =>
                [
                    'tools' => [
                        Html::a(Yii::t('app', 'Create Address'), ['create'], ['class' => 'btn btn-success'])
                    ]
                ]
        ]); ?>


</div>
