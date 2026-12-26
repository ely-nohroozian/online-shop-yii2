<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use \kartik\file\FileInput;
use \common\components\FileManager;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model common\models\general\Banner */
/* @var $form yii\widgets\ActiveForm */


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
            $initialCaption[] = $model->title;

            $initialPreviewConfig[] = [
                'caption' => $value->name,
                'url' =>  urldecode(\yii\helpers\Url::to(['banner/delete-image', 'id' => $model->id])),
                'key' => $value->id,
            ];

        }
    }
}?>

<div class="banner-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= \backend\widgets\LinkToWidget::widget([
        'form' => $form,
        'model' => $model,
        'attribute' => 'url'
    ]) ?>

    <div class="row">

        <div class="col-6">

            <?php
            $defaultStart = date("Y/m/d");;
            if (!$model->isNewRecord) {
                $defaultStart = date("Y/m/d", $model->start_date);
            }
            ?>
            <?= $form->field($model, 'start_date')->textInput(['value' => $defaultStart]);//->widget(jDate\DatePicker::className()) ?></div>
        <div class="col-6">
            <?php
            $defaultExpire = date("Y/m/d");;
            if (!$model->isNewRecord) {
                $defaultExpire = date("Y/m/d", $model->end_date);
            }
            ?>
            <?= $form->field($model, 'end_date')->textInput(['value' => $defaultExpire]);//->widget(jDate\DatePicker::className()) ?></div>
    </div>
    <div class="row">
        <div class="col-6"> <?= $form->field($model, 'position')->dropDownList($model->getPositionList())?></div>
        <div class="col-6 pt-5"><?= $form->field($model, 'active')->checkbox() ?></div>
    </div>


    <?= $form->field($model, 'url')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'image')->widget(FileInput::classname(), [
            'options' => [
                    'accept' => 'image/jpg,image/jpeg,image/gif,image/png" />',//'image/*',
            ],
        'pluginOptions' => ['previewFileType' => 'image',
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

        ],]) ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
<?php
$js = <<<JS


$('#banner-start_date, #banner-end_date').each(function(){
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