<?php

use themes\adminlte\template\Html as HtmlTemplate;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\UserSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Users';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">


    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= HtmlTemplate::Card(GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'username',
            'name',
            'family',
            'mobile',
            //'role',
            //'auth_key',
            //'password_hash',
            //'password_reset_token',
            //'email:email',
            //'status',
            //'created_at',
            //'updated_at',
            //'image_id',
            //'activation_code',
            //'national_code',
            //'access_token',
            //'expire_at',
            //'gender',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]), 'مدیر',
        [
            'head' =>
                [
                    'tools' => [
                        Html::a(Yii::t('app', 'تعریف مدیر '), ['create'], ['class' => 'btn btn-success'])
                    ]
                ]
        ]);  ?>


</div>
