<?php

use \kartik\grid\GridView;
use  kartik\editable\Editable;
use kartik\form\ActiveForm;
use \backend\widgets\ProductSelectorWidget;

/**
 * @var $model \common\models\buy\Factor
 */


$dataProvider = new \yii\data\ActiveDataProvider([
    'query' => $model->getCarts(),
    'pagination' => [
        'pageSize' => 100,
    ],
]);
?>
<?php
echo GridView::widget([
    'dataProvider' => $dataProvider,
//    'filterModel' => $searchModel,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],

        'id',
        'product.name',
        [
            'attribute' => 'price',
            'value' => function ($model) {
                return number_format($model->price);
            }
        ],

        [
            'label' => 'تعداد',
            'value' => function ($model) {
                return $model->count;
            }
        ],

    ],
]);


