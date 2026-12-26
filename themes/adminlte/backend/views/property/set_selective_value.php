<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\property\PropertySelectiveValue */


$this->params['breadcrumbs'][] = ['label' => 'ویژگی ها', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
    <div class="row wrapper border-bottom white-bg page-heading">
        <h1><?= Html::encode($this->title) ?></h1>


        <?php
        if (isset($values) && !empty($values)) {
            echo '  <h4>مقادیر موجود : </h4>';
            foreach ($values as $value) {

                echo '<span class="btn btn-info m-2 btn-val" id="' . $value->id . '">' . $value->value . '<i class="fa fa-close"></i></span>';
            }
        }
        ?>
        <div class="shop-form">


            <?php $form = ActiveForm::begin(); ?>
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'value')->textInput(['maxlength' => true]) ?>
                </div>
            </div>

            <div class="form-group">
                <?= Html::submitButton('ذخیره', ['class' => 'btn btn-success']) ?>
            </div>

            <?php ActiveForm::end(); ?>

        </div>
    </div>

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
