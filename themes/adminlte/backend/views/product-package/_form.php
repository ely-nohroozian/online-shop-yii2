<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use \yii\helpers\ArrayHelper;
use \common\models\product\Product;

/* @var $this yii\web\View */
/* @var $model common\models\product\ProductPackage */
/* @var $product_package common\models\product\ProductPackage */
/* @var $form yii\widgets\ActiveForm */


$products = Product::find()->orderBy('name')->all();
?>

    <div class="product-package-form">

        <?php $form = ActiveForm::begin(); ?>
        <div class="row">
            <div class="col-6">
                <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-6">
                <?= $form->field($model, 'price')->textInput(['maxlength' => true]) ?>
            </div>
        </div>

        <hr>

        <?php
        $reflect = new ReflectionClass($product_package);
        ?>

        <?php
        $child = $model->productPackageProducts;
        if(empty($child)){
            $child = [(object) [
                    'product_id' => null,
                    'description' => null,
            ]];
        }
        foreach ($child as $pp) {
            ?>
            <div class="row vertical-align">
                <div class="col-4">
                    <?php
                    $product_package->product_id = $pp->product_id;
                    $product_package->description = $pp->description;
                    ?>
                    <?= $form->field($product_package, 'product_id')->dropDownList(ArrayHelper::map($products, 'id', 'name'), [
                        'name' => $reflect->getShortName() . '[product_id][]'
                    ])
                        /*
                            ->widget(\kartik\select2\Select2::classname(), [
                            'data' => ArrayHelper::map($products, 'id', 'name'),
                            'options' => [
                                'placeholder' => 'انتخاب محصول',
                                'name' => 'product_id[]',
                                'dir' => 'rtl',
                            ],
                            'pluginOptions' => [
                                'allowClear' => true
                            ],
                        ])
                        */ ->label(Yii::t('app', 'Product')) ?>
                </div>
                <div class="col-6">
                    <?= $form->field($product_package, 'description')->textarea([
                        'name' => $reflect->getShortName() . '[description][]'
                    ])->label(Yii::t('app', 'Description')) ?>
                </div>
                <div class="col-2">
                    <a class="btn btn-success text-white btn-clone"><i class="fa-plus fa"></i></a>
                    <a class="btn btn-danger text-white btn-remove"><i class="fa-minus fa"></i></a>
                </div>

            </div>
            <?php
        }
        ?>
        <div class="form-group">
            <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>

<?php
$js = <<<JS

$(document.body).on('click', ".btn-clone",  function() {
    var _row = $(this).parents(".row:first");
    var select2 = _row.find('select');
    if(select2.hasClass("select2-hidden-accessible")){
        select2.select2('destroy');
    }
    
    // select2.select2("destroy");
    var _clone = _row.clone();
    _clone.find('input, textarea, select').val("");
    // _row.find('select').select2();
    // _clone.find('select').select2();
    // select2.select2();
    _clone.insertAfter(_row)
    
        
    
})

$(document.body).on('click', ".btn-remove",  function() {
    console.log($('.btn-clone').length)
    if($('.btn-clone').length >= 2){
         $(this).parents(".row:first").remove();     
    }
})
JS;
$this->registerJs($js);

foreach ($model->productPackageProducts as $pp) {
    $js = <<<JS
        $('.btn-clone:last').trigger('click');
JS;

}