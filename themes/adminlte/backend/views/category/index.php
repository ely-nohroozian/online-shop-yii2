<?php

use yii\helpers\Html;
use yii\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;

/* @var $this yii\web\View */
/* @var $searchModel common\models\CategorySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Categories');
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="row wrapper border-bottom white-bg page-heading">
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
    <div class="col-12 text-left">
        <?= HtmlTemplate::Card(GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

//            'id',
                [
                    'attribute' => 'name',
                    'format' => 'raw',
                    'value' => function ($model) {
                        return "<a href='" . \yii\helpers\Url::to(['index', 'CategorySearch' => ['parent_id' => $model->id]]) . "'>" . $model->name . "</a>";
                    }
                ],
                [
                    'label' => 'دسته بندی اصلی',
                    'format' => 'raw',
                    'value' => function ($model) use ($masterCategory) {
                        if ($model->parent_id == null) {
                            if ($masterCategory == $model->id) {
                                return "<i style='color: orange;' class=\"fas fa-star\"></i>";
                            }
                            return "<a href='" . \yii\helpers\Url::to(['setmain', 'id' => $model->id, 'CategorySearch' => ['parent_id' => $model->id]]) . "'><i style='color:gray' class=\"fas fa-star\"></i></a>";
                        }
                        return "";

                    }
                ],
                [
                    'label' => 'دسته بندی ویژه',
                    'format' => 'raw',
                    'value' => function ($model) use ($specialCategory) {
                        if ($model->parent_id == null) {
                            if ($specialCategory == $model->id) {
                                return "<i style='color: orange;' class=\"fas fa-crown\"></i>";
                            }
                            return "<a href='" . \yii\helpers\Url::to(['setspecial', 'id' => $model->id, 'CategorySearch' => ['parent_id' => $model->id]]) . "'><i style='color:gray' class=\"fas fa-crown\"></i></a>";
                        }
                        return "";

                    }
                ],

                ['class' => 'yii\grid\ActionColumn'],
            ],
        ]), $this->title,
            [
                'head' =>
                    [
                        'tools' => [
                            Html::a("ایجاد دسته بندی", ['create', 'CategorySearch' => ['parent_id' => $searchModel->parent_id]], ['class' => 'btn btn-success'])
                        ]
                    ]]); ?>


    </div>
</div>
