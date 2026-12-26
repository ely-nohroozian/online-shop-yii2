<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Category;
use kartik\depdrop\DepDrop;
use yii\helpers\Url;
use common\models\product\Product;
use kartik\select2\Select2;
use yii\web\JsExpression;
use common\models\buy\OnSaleProduct;

/* @var $this yii\web\View */
/* @var $model common\models\buy\OnSale */
/* @var $form yii\widgets\ActiveForm */
?>
<?php
$products = ArrayHelper::map(Product::find()->where(['status' => Category::STATUS_ACTIVATE])->all(), 'id', 'name');
$selectedProducts = "";
if (!$model->isNewRecord) {
    $selectedProducts = ArrayHelper::map($model->getOnSaleProducts()->all(), 'id', 'product_id');
}
?>
    <div class="product-on-sale-form">

        <?php $form = ActiveForm::begin(); ?>

        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'discount_type')->dropDownList($model->getTypes()) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'discount_amount')->textInput(['maxlength' => true]) ?>
            </div>

        </div>
        <div class="row">
            <div class="col-md-4">

                <?php

                $defaultStart = date("Y/m/d");;
                if (!$model->isNewRecord) {
                    $defaultStart = date("Y/m/d", $model->started_at);
                }
                ?>
                <?= $form->field($model, 'started_at')->textInput(['id' => 'started_at', 'value' => $defaultStart]) ?>
            </div>
            <div class="col-md-4">

                <?php
                $defaultExpire = date("Y/m/d");;
                if (!$model->isNewRecord) {
                    $defaultExpire = date("Y/m/d", $model->expired_at);
                }
                ?>

                <?= $form->field($model, 'expired_at')->textInput(['maxlength' => true, 'value' => $defaultExpire]) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'status')->dropDownList($model->getStatuses()) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <?= $form->field($model, 'products')->widget(Select2::classname(), [
                    'data' => $products,
                    'options' => ['multiple' => true, 'placeholder' => 'جست و جوی محصول', 'dir' => 'rtl', 'value' => $selectedProducts],
                    'pluginOptions' => [
                        'allowClear' => true,
                        'minimumInputLength' => 3,
                        'language' => [
                            'errorLoading' => new  JsExpression("function () { return 'Waiting for results...'; }"),
                        ],
                        'ajax' => [
                            'url' => Url::to(['product-list']),
                            'dataType' => 'json',
                            'data' => new JsExpression('function(params) { return {q:params.term}; }')
                        ],
                        'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
                        'templateResult' => new JsExpression('function(city) { return city.text; }'),
                        'templateSelection' => new JsExpression('function (city) { return city.text; }'),
                    ],
                ]);

                ?>
            </div>

        </div>

        <div class="form-group">
            <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>

<?php
$js = <<<JS

$('#started_at, #onsale-expired_at').each(function(){
   var _value = $(this).val();
   var _id = $(this).attr('id');
   if(_value != ""){
       _value = new Date(_value)
   }
    $(this).MdPersianDateTimePicker({ 
          targetTextSelector: '#'+_id,
          targetDateSelector: '#inputHiddenDate1',
          selectedDate : _value,
          englishNumber : true,
          textFormat : 'yyyy-MM-dd'
        });
})

   
JS;

$this->registerJs($js, \yii\web\View::POS_END);
?>
<?php
$jsAddProduct = <<< JS
 $("#subcat1-id").click(function () {
       console.log($(this))
    });
JS;

$this->registerJs($jsAddProduct);
