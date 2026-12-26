<?php

use Codeception\Module\Yii2;
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;
use yii\widgets\Breadcrumbs;

?>
    <div class="container-fluid">
        <div class="main products">
            <?= Breadcrumbs::widget([
                'homeLink' => [
//                    'label' => '<i class="fa fa-home"></i><span>صفحه اصلی</span> ',
                    'label' => 'صفحه اصلی ',
                    'url' => Yii::$app->homeUrl,
                    'encode' => false// Requested feature
                ],

                'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
            ])
            ?>
        </div>
        
        <?php
        $form = ActiveForm::begin();
        ?>

        <div class="row">
            <div class="col-lg-12">
                <div class="alert alert-warning font-weight-light">
                    کاربر گرامی ؛ قیمت های فروش عمده با قیمت های فروش تک متفاوت بوده و پس از ثبت سفارش جهت هماهنگی با شما تماس حاصل خواهد شد

                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">

                <div class="row">
                    <div class="col-6">
                        <div class="mb-3 ">
                            <label for="exampleFormControlInput1" class="form-label"> نام خریدار <i style="color:red">(اجباری)</i></label>
                            <?= Html::activeTextInput($WholeSaleModel, 'name', ['class' => "form-control", 'required' => 'required']) ?>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="mb-3 ">
                            <label for="exampleFormControlInput1" class="form-label"> شماره تماس <i style="color:red">(اجباری)</i></label>
                            <?= Html::activeTextInput($WholeSaleModel, 'phone', ['class' => "form-control", 'required' => 'required']) ?>
                        </div>
                    </div>
                </div>


                <div class="row mb-3" style="background-color: #f3f3f3">
                    <div class="col-lg-7">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">نام محصول</label>
                            <?= Html::activeDropDownList($model, 'product_id[]', [], ['id' => null, 'class' => "form-control product-select2"]) ?>
                        </div>
                    </div>
                    <div class="col-lg-1 col-6">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">تعداد </label>
                            <?= Html::activeTextInput($model, 'quantity[]', ['class' => "form-control"]) ?>
                        </div>
                    </div>
                    <div class="col-lg-2  col-6">
                        <label for="exampleFormControlInput1" class="form-label visible-print">&nbsp; </label>
                        <div>
                            <a class="btn btn-success text-white btn-clone"><i class="fa-plus fa"></i> افزودن محصول </a>
                            <a class="btn btn-danger text-white btn-remove"><i class="fa-minus fa"></i> حذف محصول</a>
                        </div>
                    </div>

                </div>




                <div class="row">
                    <div class="col-lg-12 text-end">
                        <input type="submit" value="ثبت درخواست" class="btn btn-success">
                    </div>
                </div>
            </div>
        </div>
        
        <?php
        ActiveForm::end();
        ?>
    </div>

<style>
    .select2-container--default .select2-selection--single{
        height: 37px;
    }

</style>
<?php
$productList = \yii\helpers\Url::to(['product/wholesale-product']);
$js = <<<JS

function applySelect2(){
    $('.product-select2').each(function(){
        console.log($(this))
        $(this).select2({
         dir: "rtl",
         language: {
          inputTooShort: function () {
            return "حداقل 3 کاراکتر  برای جستحو نیاز است";
          },
        noResults: function () {
            return "محصولی یافت نشد";
          }

        },
         minimumInputLength:3,
        ajax: {
            url: '$productList',
            dataType: 'json'
            // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
          }
    });    
    })
    applyCss();
}

function applyCss(){
    $('.btn-clone').hide().last().show();
    $('.btn-remove').show().last().hide();
}

$(document.body).on('click', ".btn-clone",  function() {
    
    var _row = $(this).parents(".row:first");
    var select2 = _row.find('select');
    if(select2.hasClass("select2-hidden-accessible")){
        select2.select2('destroy');
    }
    
    var _clone = _row.clone();
    _clone.find('input, textarea, select').val("");
    _clone.insertAfter(_row)   
    applySelect2()
    
})

$(document.body).on('click', ".btn-remove",  function() {
    console.log($('.btn-clone').length)
    if($('.btn-clone').length >= 2){
         $(this).parents(".row:first").remove();     
    }
})


applySelect2();
$(".js-example-tags").select2({
  tags: true
});
JS;

$this->registerJS($js);
