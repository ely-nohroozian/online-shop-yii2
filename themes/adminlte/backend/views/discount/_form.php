<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\product\Discount */
/* @var $form yii\widgets\ActiveForm */
?>

<?php
$categories = \yii\helpers\ArrayHelper::map(\common\models\Category::find()->where(['in', 'id', Yii::$app->shop->getCategory()])->all(), 'id', 'name');
$products = \yii\helpers\ArrayHelper::map(\common\models\product\Product::find()->where(['shop_id' => Yii::$app->shop->getId()])->all(), 'id', 'name');

?>
<?php
if (!$model->isNewRecord) {

    if ($model->type == \common\models\product\Discount::TYPE_CATEGORY) {
        $default = "category";
    } else {
        $default = "product";
    }
    $modelIds = \common\models\product\DiscountId::find()->where(['discount_id' => $model->id])->indexBy(['id'])->all();
    $modelIds = array_keys($modelIds);
} else {
    $default = null;
    $modelIds = null;
}


?>
<?php $form = ActiveForm::begin([
   // 'enableAjaxValidation' => true,
    'id' => 'discount-form',
//    'encodeErrorSummary' => true,
//    'errorSummaryCssClass' => 'help-block',
]); ?>
<div class="error">
    <?= Html::errorSummary($model, ['encode' => false]) ?>
</div>


<div class="row">

    <div class="col-md-4">
        <?= $form->field($model, 'type')->widget(\kartik\select2\Select2::classname(), [
            'data' => $model->getDiscounts(),
            'options' => ['placeholder' => 'انتخاب نوع تخفیف', 'dir' => 'rtl' , 'value' => ($default == null ?  "" : $model->type)],
            'pluginOptions' => [
                'allowClear' => true
            ],
        ])->label() ?>
    </div>

    <div class="col-md-4 <?= ($default == null ?  "hidden" : ($model->type == \common\models\product\Discount::TYPE_CATEGORY ? "" : "hidden"))?>" id="cat-div">
        <?= $form->field($model, 'categories')->widget(\kartik\select2\Select2::classname(), [
            'data' => $categories,
            'options' => ['placeholder' => 'انتخاب دسته بندی', 'dir' => 'rtl', 'multiple' => true , 'value' => ($default == null ?  "" : $modelIds)],
            'pluginOptions' => [
                'allowClear' => true,
                'tags' => true
            ],
        ])->label() ?>
    </div>
    <div class="col-md-4 <?= ($default == null ?  "hidden" : ($model->type == \common\models\product\Discount::TYPE_PRODUCT  ? "" : "hidden"))?>" id="product-div">
        <?= $form->field($model, 'products')->widget(\kartik\select2\Select2::classname(), [
            'data' => $products,
            'options' => ['placeholder' => 'انتخاب محصول', 'dir' => 'rtl', 'multiple' => true , 'value' => ($default == null ?  "" : $modelIds)],
            'pluginOptions' => [
                'allowClear' => true,
                'tags' => true
            ],
        ])->label() ?>
    </div>
    <div class="col-md-4 <?= ($default == null ?  "hidden" : ($model->type == \common\models\product\Discount::TYPE_CODE  ? "" : "hidden"))?>" id="code-div">
        <?= $form->field($model, 'code') ?>
    </div>
    <div class="col-md-4">
        <?= $form->field($model, 'status')->dropDownList($model->getStatuses()) ?>
    </div>

</div>
<div class="row">

    <div class="col-md-2">
        <?= $form->field($model, 'first_buy')->checkbox(); ?>
        <?= $form->field($model, 'isPercentage')->checkbox(); ?>
    </div>
    <div class="col-md-4">
        <?= $form->field($model, 'amount')->textInput() ?>
    </div>
    <div class="col-md-4">
        <input id="discount-expired_at_unix" name="expired_at_unix" type="hidden">
        <?= $form->field($model, 'expired_at')->textInput() ?>
    </div>

</div>

<div class="form-group">
    <?= Html::submitButton('ذخیره', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>

<?php

$selectLinkTypeJs = <<< JS
$("body").on("change" , "#discount-type" , function (){
   if( $(this).val() == 1 ){
       $("#cat-div").removeClass("hidden");
       $("#product-div").addClass("hidden");
        $("#code-div").addClass("hidden");
   }
   
   if( $(this).val() == 2 ){
       $("#product-div").removeClass("hidden");
       $("#cat-div").addClass("hidden");
        $("#code-div").addClass("hidden");
   }
   
   if( $(this).val() == 5 ){
        $("#code-div").removeClass("hidden");
       $("#product-div").addClass("hidden");
       $("#cat-div").addClass("hidden");
   }
   
   if( $(this).val() == 3 ){
        $("#code-div").addClass("hidden");
       $("#product-div").addClass("hidden");
       $("#cat-div").addClass("hidden");
   }
   
})
JS;
$this->registerJs($selectLinkTypeJs);
?>

<?php

$this->registerJsFile("@web/persianDate/persian-date.js", ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile("@web/persianDate/persian-datepicker.js", ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerCssFile("@web/persianDate/persian-datepicker.css");

$js = <<<JS
    $(document).ready(function(){
        $('#discount-expired_at').persianDatepicker({
            altField: '#discount-expired_at_unix',
            timePicker: {
                enabled: true,
                meridiem: {
                    enabled: true
                },
                second:{
                    enabled:false
                }
            }
        });
    });
JS;


$this->registerJs($js, \yii\web\View::POS_END);


?>
