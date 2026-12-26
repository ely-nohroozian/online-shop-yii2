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
    <div class="row">
        <div class="col-md-12 text-right">
            <a id="add-product" class="btn btn-secondary text-white">
                <i class="fas fa-plus"></i>
                افزودن محصول
            </a>
        </div>
        <div id="myform" class="d-none">
            <div class="col-md-12">
                <?php
                $form = ActiveForm::begin();
                $factorModel = new \common\models\buy\Cart();
                ?>
                <div class="row">
                    <div class="col-md-6">
                        <?= ProductSelectorWidget::widget([
                            'form' => $form,
                            'model' => $factorModel,
                            'attribute' => 'product_id',
                        ]); ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($factorModel, 'count')->textInput(); ?>
                    </div>

                    <?php ActiveForm::end() ?>

                </div>
            </div>
        </div>
    </div>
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

