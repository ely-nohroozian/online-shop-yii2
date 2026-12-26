<?php

use yii\helpers\Html;
use yii\grid\GridView;

?>
    <div class="row wrapper border-bottom white-bg page-heading">
<?php

echo \kartik\grid\GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],
        'name',
        [
            'attribute' => 'type',
            'value' => function ($model) {
                if ($model->type == \common\models\property\PropertyName::TYPE_TEXT)
                    return "ویژگی انتخابی";
                if ($model->type == \common\models\property\PropertyName::TYPE_SELECTIVE)
                    return "ویژگی متنی";
            },


        ],
        'shop.name',

        ['class' => 'yii\grid\ActionColumn',
            'template' => ' {set}',
           'header' => 'تخصیص دسته بندی به ویژگی',
            'buttons' => [

                'set' => function ($url, $model) {
                    return Html::a('<span class="btn btn-success btn-xs"><i class="fa fa-save"></i></span>', $url);
                },


            ],
            'urlCreator' => function ($action, $model, $key, $index) {
                switch ($action) {
                    case 'set':
                        return \yii\helpers\BaseUrl::toRoute(['assign-cat', 'id' => $model->id]);
                        break;

                }
            }
        ],


        ['class' => 'yii\grid\ActionColumn'],
    ],
]);

?>
    </div>
