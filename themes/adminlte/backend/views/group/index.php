<?php

use yii\helpers\Html;
use yii\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;


/* @var $this yii\web\View */
/* @var $searchModel common\models\user\GroupSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Groups';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="group-index">



    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'title',
            'description:ntext',
            'status',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]), $this->title,
    [
        'head' =>
        [
            'tools' => [
                Html::a('Create Group', ['create'], ['class' => 'btn btn-success'])
            ]
        ]
    ]); ?>


</div>
