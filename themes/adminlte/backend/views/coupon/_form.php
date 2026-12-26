<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\product\Product;
use yii\helpers\ArrayHelper;
use common\models\Category;
use kartik\select2\Select2;
use common\models\User;
use yii\helpers\Url;
use yii\web\JsExpression;

/* @var $this yii\web\View */
/* @var $model common\models\buy\coupon */
/* @var $form yii\widgets\ActiveForm */
?>
<?php
$categories = ArrayHelper::map(Category::find()->where(['status' => Category::STATUS_ACTIVATE])->all(), 'id', 'name');
$products = ArrayHelper::map(Product::find()->where(['status' => Category::STATUS_ACTIVATE])->all(), 'id', 'name');
$users = ArrayHelper::map(User::find()->where(['status' => Category::STATUS_ACTIVATE])->all(), 'id', 'mobile');
?>

<?php
$selectedExcludeCats = "";
$selectedCats = "";
$selectedExcludeProducts = "";
$selectedProducts = "";
$selectedUsers = "";
if (!$model->isNewRecord) {
    $selectedExcludeCats = explode(",", json_decode($model->exclude_categories, 1));
    $selectedCats = explode(",", json_decode($model->categories, 1));
    $selectedExcludeProducts = explode(",", json_decode($model->exclude_products, 1));
    $selectedProducts = explode(",", json_decode($model->products, 1));
    $selectedUsers = explode(",", json_decode($model->users, 1));
}
?>

<div class="slider-form">

    <div class="container">
        <?php $form = ActiveForm::begin(); ?>
        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'code')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'status')->dropDownList($model->getStatuses()) ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
            </div>

        </div>


        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#tab-1"
                                    aria-expanded="false">همگانی</a></li>
            <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#tab-2"
                                    aria-expanded="false">محدودیت های دسترسی</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-3" aria-expanded="true">
                    محدودیت های استفاده
                </a></li>

        </ul>

        <div class="tab-content">

            <div class="tab-pane  active" id="tab-1" role="tabpanel" aria-expanded="true">
                <article>
                    <div class="row">
                        <div class="col-md-4">
                            <?= $form->field($model, 'discount_type')->dropDownList($model->getTypes()) ?>
                        </div>
                        <div class="col-md-4">
                            <?= $form->field($model, 'amount')->textInput(['maxlength' => true]) ?>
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

                            <?= $form->field($model, 'started_at')->textInput(['value' => $defaultStart]) ?>
                        </div>
                        <div class="col-md-4">
                            <?php
                            $defaultExpire = date("Y/m/d");;
                            if (!$model->isNewRecord) {
                                $defaultExpire = date("Y/m/d", $model->expired_at);
                            }
                            ?>
                            <?= $form->field($model, 'expired_at')->textInput(['value' => $defaultExpire]) ?>
                        </div>
                        <div class="col-md-4" style="margin-top:35px !important;">
                            <?= $form->field($model, 'free_delivery')->checkbox() ?>
                        </div>
                    </div>
                </article>
            </div>
            <div class="tab-pane " id="tab-2" role="tabpanel" aria-expanded="true">
                <article>
                    <div class="row">
                        <div class="col-md-3" style="margin-top:35px !important;">
                            <?= $form->field($model, 'exclude_sale_items')->checkbox() ?>
                        </div>
                        <div class="col-md-3" style="margin-top:35px !important;">
                            <?= $form->field($model, 'exclude_package')->checkbox() ?>
                        </div>
                        <div class="col-md-3" style="margin-top:35px !important;">
                            <?= $form->field($model, 'first_buy')->checkbox() ?>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-md-6">
                            <?= $form->field($model, 'minimum_amount')->textInput() ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'maximum_amount')->textInput() ?>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6">
                            <?= $form->field($model, 'products')->widget(Select2::classname(), [
                                'data' => $products,
                                'options' => ['multiple' => true, 'placeholder' => 'جست و جوی محصول', 'dir' => 'rtl','value' => $selectedProducts],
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
                        <div class="col-md-6">
                            <?= $form->field($model, 'exclude_products')->widget(Select2::classname(), [
                                'data' => $products,
                                'options' => ['multiple' => true, 'placeholder' => 'جست و جوی محصول', 'dir' => 'rtl','value' => $selectedExcludeProducts],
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
                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'categories')->widget(Select2::classname(), [
                                'data' => $categories,
                                'options' => ['multiple' => true, 'placeholder' => 'جست و جوی دسته بندی', 'dir' => 'rtl', 'value' => $selectedCats],
                                'pluginOptions' => [
                                    'allowClear' => true,
                                    'minimumInputLength' => 3,
                                    'language' => [
                                        'errorLoading' => new  JsExpression("function () { return 'Waiting for results...'; }"),
                                    ],
                                    'ajax' => [
                                        'url' => Url::to(['category-list']),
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
                        <div class="col-md-6">
                            <?= $form->field($model, 'exclude_categories')->widget(Select2::classname(), [
                                'data' => $categories,
                                'options' => ['multiple' => true, 'placeholder' => 'جست و جوی دسته بندی', 'dir' => 'rtl','value' => $selectedExcludeCats],
                                'pluginOptions' => [
                                    'allowClear' => true,
                                    'minimumInputLength' => 3,
                                    'language' => [
                                        'errorLoading' => new  JsExpression("function () { return 'Waiting for results...'; }"),
                                    ],
                                    'ajax' => [
                                        'url' => Url::to(['category-list']),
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
                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'users')->widget(Select2::classname(), [
                                'data' => $users,
                                'options' => ['multiple' => true, 'placeholder' => 'جست و جوی کاربر', 'dir' => 'rtl', 'value' => $selectedUsers],
                                'pluginOptions' => [
                                    'allowClear' => true,
                                    'minimumInputLength' => 3,
                                    'language' => [
                                        'errorLoading' => new  JsExpression("function () { return 'Waiting for results...'; }"),
                                    ],
                                    'ajax' => [
                                        'url' => Url::to(['user-list']),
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
                </article>
            </div>
            <div class="tab-pane " id="tab-3" role="tabpanel" aria-expanded="true">
                <article>
                    <div class="row">

                        <div class="col-md-4">
                            <?= $form->field($model, 'usage_limit')->textInput() ?>
                        </div>
                        <div class="col-md-4">
                            <?= $form->field($model, 'usage_limit_per_user')->textInput() ?>
                        </div>

                    </div>
                </article>
            </div>
        </div>


        <div class="form-group">
            <?= Html::submitButton('ذخیره', ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

</div>
<?php
$js = <<<JS
$('#coupon-started_at, #coupon-expired_at').each(function(){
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