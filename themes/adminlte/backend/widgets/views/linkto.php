<?php
use \yii\bootstrap4\Html;
$randomId = uniqid("id_");
?>
<div class="row">
    <div class="col-md-6">
        <?=Html::dropDownList('linkto-widget', '', [
            'product' => 'محصول',
            'category' => 'دسته بندی',
            'package' => 'محصولات ترکیبی',
            'filter' => 'فیلتر',
        ],[
            'data-linklist' => $randomId,
            'class' => 'form-control'
        ]);?>
    </div>
    <div class="col-md-6">
        <?=Html::dropDownList('linkto-widget-list', '', [],[
            'id' => $randomId,
            'class' => 'form-control'
        ]);?>
    </div>
</div>
<?php
echo $form->field($model, $attribute)->label(false)->hiddenInput();
