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

        'product.name',
        [
            'attribute' => 'price',
            'value' => function ($model) {
                return number_format($model->price);
            }
        ],

        [
            'label' => 'مجموع',
            'value' => function ($model) {
                return number_format($model->count * $model->price);
            }
        ],
        [
            'class' => 'yii\grid\ActionColumn',
            'template' => '{delete}',
            'urlCreator' => function ($action, $model, $key, $index) {

                if ($action === 'delete') {
//                    $url = \yii\helpers\Url::current(['action' => 'card-delete', 'card_id' => $model->id]);
                    $url = \yii\helpers\Url::to(['card-delete' , 'id' => $model->id]);
                    return $url;
                }

            }
        ],
    ],
]);

$js = <<<JS
$('#add-product').click(function() {
    BootstrapDialog.show({
        message : $('#myform > div'),
        onhide: function(dialogRef){
            $('#myform').html(dialogRef.getMessage())
        },
        buttons: [{
                label: 'افزودن',
                cssClass: 'btn-success',
                action: function(dialogRef){
                    $('<form action="" method=post></form>').append(dialogRef.getMessage()).appendTo('body').submit()
                    dialogItself.close();
                }
            }, {
                label: 'بستن',
                action: function(dialogItself){
                    dialogItself.close();
                }
            }]
    })
})
JS;
$this->registerJs($js);

