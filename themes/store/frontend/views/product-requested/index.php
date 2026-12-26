<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;

/* @var $this yii\web\View */
/* @var $searchModel common\models\product\ProductRequestedSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Product Requesteds');
$this->params['breadcrumbs'][] = $this->title;

?>


<p>
    <?= Html::a('Create Request', ['create'], ['class' => 'btn btn-success']) ?>
</p>


    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
//        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

//            'id',
            'description:ntext',
            [
                'format' => 'raw',
                'attribute' => 'active',
                'value' => function ($model) {
                    if($model->active){
                        return "<i class=\"fas fa-check\" ></i>";
                    }
                    return "<i class=\"fas fa-times\"></i>";
                }
            ],

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => "{view} "
            ],
        ],
    ]), $this->title); ?>


