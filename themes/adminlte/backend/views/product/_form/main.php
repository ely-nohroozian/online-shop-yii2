<article class="product">
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
             <?= $form->field($model, 'second_name')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'code')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'category_id')->widget(\kartik\select2\Select2::classname(), [
                'data' => $categories,
                'options' => [
                    'multiple' => 'multiple',
                    'placeholder' => 'انتخاب دسته بندی',
                    'dir' => 'rtl',
                    'value' => $model->getCategory_id(),
                ],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ])->label() ?>

        </div>

    </div>

    <div class="row">


        <div class="col-md-6">
            <?= $form->field($model, 'status')->dropDownList([
                0 => 'غیر فعال',
                1 => 'فعال'
            ]) ?>
        </div>
    </div>
</article>

<?php
$js = <<<JS
$('#static_price').click(function() {
    BootstrapDialog.confirm({
            title: 'تایید',
            message: 'آیا قیمت گذاری جدیدی مد نظر دارید؟',
            type: BootstrapDialog.TYPE_INFO, // <-- Default value is BootstrapDialog.TYPE_PRIMARY
            closable: true, // <-- Default value is false
            draggable: true, // <-- Default value is false
            btnCancelLabel: 'قیمت اشتباه وارد شده', // <-- Default value is 'Cancel',
            btnOKLabel: 'بله قیمت تغییر کرده', // <-- Default value is 'OK',
            btnOKClass: 'btn-info', // <-- If you didn't specify it, dialog type will be used,
            callback: function(result) {
                $('#price').prop('readonly', false);
                if(result) {
                    $('#history_price').val("1");
                    $('#static_price i').attr("class","fas fa-chart-line");
                }else {
                    $('#history_price').val("0");
                    $('#static_price i').attr("class","fas fa-pen");
                }
            }
        });
})
JS;
$this->registerJS($js);
