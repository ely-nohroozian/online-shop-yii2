<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use \common\models\property\PropertyCategory;
use \yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model common\models\property\PropertyName */
/* @var $form yii\widgets\ActiveForm */

$this->title = 'ایجاد ویژگی';
$this->params['breadcrumbs'][] = ['label' => 'ویژگی ها', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<?php
if (!$model->isNewRecord && $model->type == \common\models\property\PropertyName::TYPE_SELECTIVE) {
    $selectiveBox = 1;

} else {
    $selectiveBox = 0;
}
?>
<div class=" wrapper border-bottom white-bg page-heading">


    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'type')->dropDownList($model->getPropertiesType(), ['options' => [$model->type => ['Selected' => true]]]) ?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'parent_id')->dropDownList(
                ArrayHelper::map(
                    PropertyCategory::find()->orderBy('name asc')->all(),
                        'id', 'name'
                )
                    , ['options' => [$model->parent_id => ['Selected' => true]]]) ?>
        </div>
    </div>


    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'ذخیره' : "ویرایش", ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>


    <?php
    if(!$model->isNewRecord && $model->type != $model::TYPE_TEXT){

        ?>
            <hr>
        <div class="<?= $selectiveBox ? "" : "hidden" ?>" id="selectiveValues">
            <?php $form2 = ActiveForm::begin(['action' => \yii\helpers\BaseUrl::toRoute(['set-selective-value', 'id' => $model->id])]); ?>

            <div class="row wrapper border-bottom white-bg page-heading">
                <div class="col-md-12">
                    <?php
                    if (isset($values) && !empty($values)) {
                        echo '  <label>مقادیر موجود : </label>';
                        foreach ($values as $value) {

                            echo '<span class="btn btn-info m-2 btn-val" id="' . $value->id . '">' . $value->value . '<i class="fa fa-close"></i></span>';
                        }
                    }
                    ?>
                </div>


                    <div class="col-md-3">
                        <?= $form2->field($modelValue, 'value')->textInput(['maxlength' => true]) ?>
                    </div>
                <div class="col-md-1">
                    <div class="form-group">
                    <label>&nbsp;</label>
                    <?= Html::submitButton('افزودن', ['class' => 'btn btn-success btn-block']) ?>
                    </div>
                </div>



            </div>
            <?php ActiveForm::end(); ?>


        </div>
    <?php } ?>
</div>

<?php
$urlDel = \yii\helpers\Url::to(['property/del-value']);
$delValue = <<< JS
$("body").on("click" , ".btn-val" , function (){
  var _this =  $(this);
  var _id =  $(this).attr('id');
   $.ajax({
       url: '{$urlDel}',
       type: 'get',
       data: {
                id : _id,
           
             },
       success: function (data) {
           _this.remove();
           
         swal({
                            icon: 'success',
                            text: 'با موفقیت حذف شد',
                            buttons:false,
                            // showConfirmButton: false,
                            timer: 3000
                        });
    
       }
  });
  
})
JS;
$this->registerJs($delValue);

$propertyType = <<< JS
$("body").on("change" , "#propertyname-type" , function (){
   if( $(this).val() == 2 ){
       $("#selectiveValues").addClass("hidden");
   }else{
       $("#selectiveValues").removeClass("hidden");
   }
})
JS;
$this->registerJs($propertyType);
