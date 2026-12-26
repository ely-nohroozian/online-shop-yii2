<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\ShopSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'لیست فروشگاه ها';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row wrapper border-bottom white-bg page-heading">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('ایجاد فروشگاه', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'name',
            'url',
            'user.username',
            'template.title',
            'city.name',
            'english_name',
            [
                    'format' => 'raw',
                'attribute' => 'categories',
                'value' => function ($model) {
                    $cats = $model->shopCategories;
                    $value = "";
                    if (!empty($cats)) {
                        foreach ($cats as $cat) {
                            $value .= "<span class='btn btn-sm btn-primary m-1'>" . $cat->category->name . "</span>";
                        }
                    }
                    return $value;
                }
            ],


            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>


</div>
