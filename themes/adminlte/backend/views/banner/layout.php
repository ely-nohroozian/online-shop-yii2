<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use \kartik\file\FileInput;
use \common\components\FileManager;
use yii\helpers\Url;
use \yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $model common\models\general\Banner */
/* @var $form yii\widgets\ActiveForm */


$initialPreview = [];
$initialCaption = [];
$deleteUrl = [];
$selections = [];
$initialPreviewConfig = [];


?>

<div class="banner-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-6">
            <?= $form->field($model, 'banner_id[0-0]')->dropDownList(ArrayHelper::map($banners, 'id', 'title'), [
                'prompt' => 'بدون انتخاب',
                'value' => isset($all['0-0'])?$all['0-0']['banner_id']:null,
            ])->label('موقعیت 1')?>
        </div>
        <div class="col-6">
            <?= $form->field($model, 'banner_id[0-1]')->dropDownList(ArrayHelper::map($banners, 'id', 'title'), [
                'prompt' => 'بدون انتخاب',
                'value' => isset($all['0-1'])?$all['0-1']['banner_id']:null,
            ])->label('موقعیت 2')?>
        </div>
    </div>
    <div class="row">
        <div class="col-6">
            <?= $form->field($model, 'banner_id[1-0]')->dropDownList(ArrayHelper::map($banners, 'id', 'title'), [
                'prompt' => 'بدون انتخاب',
                'value' => isset($all['1-0'])?$all['1-0']['banner_id']:null,
            ])->label('موقعیت 3')?>
        </div>
        <div class="col-6">
            <?= $form->field($model, 'banner_id[1-1]')->dropDownList(ArrayHelper::map($banners, 'id', 'title'), [
                'prompt' => 'بدون انتخاب',
                'value' => isset($all['1-1'])?$all['1-1']['banner_id']:null,
            ])->label('موقعیت 4')?>
        </div>
    </div>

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