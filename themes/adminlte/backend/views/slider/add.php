<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\file\FileInput;
use themes\adminlte\template\Html as HtmlTemplate;

/* @var $this yii\web\View */
/* @var $model common\models\product\Product */
/* @var $form yii\widgets\ActiveForm */
?>
<?php
$initialPreview = [];
$initialCaption = [];
$deleteUrl = [];
$selections = [];
//$otherActionButtons=[];
$initialPreviewConfig = [];


if (!$model->isNewRecord) {


    $initialCaption[] = $model->title;
    $initialPreviewConfig[] = [
        'caption' => $model->title,
        // 'downloadUrl' => $model->getImageUriById($value->id),
        'key' => $model->id,
    ];
    $initialPreview = $model->getImageUrl($model->id);
}

$categories = \yii\helpers\ArrayHelper::map(\common\models\Category::find()->where(['in', 'id', Yii::$app->shop->getCategory()])->all(), 'id', 'name');
$products = \yii\helpers\ArrayHelper::map(\common\models\product\Product::find()->where(['shop_id' => Yii::$app->shop->getId()])->all(), 'id', 'name');

if (!$model->isNewRecord) {
    $linkData = json_decode($model->link, 0);
    if ($linkData->type == "category") {
        $default = "category";
    } else {
        $default = "product";
    }
    $linkId = $linkData->id;
} else {
    $default = null;
}
ob_start();
?>
    <div >
        <?php $form = ActiveForm::begin(); ?>
        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            </div>

            <div class="col-md-4">
                <label for="sel1">لینک به :</label>
                <select class="form-control" id="linkType" name="linkTypeSelect">
                    <option value="1" <?= ($default == "category" ? "selected" : "") ?>>دسته بندی خاص</option>
                    <option value="2" <?= ($default == "product" ? "selected" : "") ?>>محصول خاص</option>

                </select>

            </div>

            <div class="col-md-4  <?= ($model->isNewRecord ? "" : ($default == "category" ? "" : "hidden")) ?>"
                 id="cat-link">
                <?= $form->field($model, 'categories')->widget(\kartik\select2\Select2::classname(), [
                    'data' => $categories,
                    'options' => ['placeholder' => 'انتخاب دسته بندی', 'dir' => 'rtl', 'value' => ($default == "category" ? $linkId : "")],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ])->label() ?>
            </div>

            <div class="col-md-4 <?= ($model->isNewRecord ? "hidden" : ($default == "product" ? "" : "hidden")) ?> ?> "
                 id="product-link">
                <?= $form->field($model, 'products')->widget(\kartik\select2\Select2::classname(), [
                    'data' => $products,
                    'options' => ['placeholder' => 'انتخاب محصول', 'dir' => 'rtl', 'value' => ($default == "product" ? $linkId : "")],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ])->label() ?>
            </div>

        </div>

        <div class="row">
            <div class="col-md-12">
                <?php
                if ($model->isNewRecord) {
                    $required = true;
                } else {
                    $required = false;
                }
                echo $form->field($model, 'images')->widget(FileInput::classname(), ['options' => ['accept' => 'image/jpg,image/jpeg" />',//'image/*',
                ],
                    'pluginOptions' => ['previewFileType' => 'image',
                        'required' => $required,
                        'showUpload' => false,
                        'showDrag' => false,
                        'initialPreview' => $initialPreview,
                        'initialPreviewAsData' => true,
                        'overwriteInitial' => true,
                        'initialPreviewConfig' => $initialPreviewConfig,
                        'mainClass' => 'input-group-lg',
                        //'maxImageWidth'=> 1000,
                        'maxFileCount' => 1
                        // 'maxImageHeight'=> 500,
                        //  'maxFileSize'=>2800

                    ],]);
                ?>
            </div>


        </div>


        <div class="form-group">
            <?= Html::submitButton('ذخیره', ['class' => 'btn btn-success mt-5']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>

<?php

$content = ob_get_contents();
ob_end_clean();
echo HtmlTemplate::Card($content);
if ($default == null) {
    $selectLinkTypeJs = <<< JS
$("body").on("change" , "#linkType" , function (){
   if( $(this).val() == 2 ){
       $("#product-link").removeClass("hidden");
       $("#cat-link").addClass("hidden");
   }else{
       $("#product-link").addClass("hidden");
       $("#cat-link").removeClass("hidden");
   }
})
JS;
    $this->registerJs($selectLinkTypeJs);

}


