<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use \common\components\FileManager;
use yii\helpers\Url;
use \common\models\Category;
use \yii\helpers\ArrayHelper;


/* @var $this yii\web\View */
/* @var $model common\models\Category */
/* @var $form yii\widgets\ActiveForm */
?>

<?php
$dataList = Category::find()->all();
$data = ArrayHelper::map($dataList, 'id', 'name');

$initialPreview = [];
$initialCaption = [];
$deleteUrl = [];
$selections = [];
$initialPreviewConfig = [];



if (!$model->isNewRecord) {
    $product_id = $model->id;
    if (!is_null($model->collection_id)) {
        $gallery = $model->collection->files;
        foreach ($gallery as $key => $value) {
            $initialPreview[] = Url::to(['file/image', 'section' =>  FileManager::$SECTION_PRODUCT, 'collectionId'=> $model->collection_id, 'fileId' => $value['id']]);
            $initialCaption[] = $model->name;

            $initialPreviewConfig[] = [
                'caption' => $value->name,
                'url' =>  urldecode(\yii\helpers\Url::to(['category/delete-image', 'category_id' => $model->id])),
                'key' => $value->id,
            ];

        }
    }
}
?>

<div class="category-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'parent_id')->widget(\kartik\select2\Select2::classname(), [
                'data' => $data,
                'options' => ['placeholder' => 'انتخاب دسته بندی اصلی', 'dir' => 'rtl'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ])->label() ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <?php

            echo $form->field($model, 'icon')->widget(\kartik\file\FileInput::classname(), ['options' => ['accept' => 'image/jpg,image/jpeg" />',//'image/*',
            ],
                'pluginOptions' => ['previewFileType' => 'image',
                    'showUpload' => false,
                    'showDrag' => false,
                    'initialPreview' => $initialPreview,
                    'initialPreviewAsData' => true,
                    'overwriteInitial' => true,
                    'initialPreviewConfig' => $initialPreviewConfig,
                    'mainClass' => 'input-group-lg',
//                    'allowedFileExtensions' => ['png'],
                    //'maxImageWidth'=> 1000,
                    'maxFileCount' => 1
                    // 'maxImageHeight'=> 500,
                    //  'maxFileSize'=>2800

                ],]);
            ?>
        </div>


    </div>


    <div class="form-group">
        <?= Html::submitButton('ذخیره', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
