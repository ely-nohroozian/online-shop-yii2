<?php

use common\models\property\PropertyName;
use \yii\helpers\ArrayHelper;
use \common\models\property\ProductPropertyAssignVariant;

?>
    <div class="row">
        <div class="col-md-6">
            <?php
            if ($model->isNewRecord) {
                echo $form->field($model, 'price')->textInput(['maxlength' => true, 'data-mask' => '999,999,999 تومان'])->label('قیمت پایه');
            } else {
                ?>
                <div class="row">
                    <div class="col-10">
                        <?php

                        if($model->isNewRecord){
                            $tmpProduct = \common\models\product\ProductTemp::findOne(['id' => $model->id]);
                            if(!empty($tmpProduct)){
                                $model->price = $tmpProduct->price;
                            }
                        }

                        ?>
                        <?= $form->field($model, 'price')->textInput([
                            'maxlength' => true,
                            'data-mask' => '999,999,999 تومان',
                            'readonly' => 'readonly',
                            'id' => 'price'
                        ])->label('قیمت پایه'); ?>
                    </div>
                    <div class="col-2 mr-0 "><label>&nbsp;</label>
                        <a id="static_price" class="btn btn-secondary text-white btn-block">
                            <i class="fa fa-pen" aria-hidden="true"></i>
                        </a></div>
                </div>
                <?php
            }
            echo $form->field($model, 'is_history')->hiddenInput(['value' => "0", 'id' => 'history_price'])->label(false);
            ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'stock')->textInput(['maxlength' => true]) ?>
        </div>
    </div>

    <div>
        <hr>
    </div>

<?php
$selectiveProperties = PropertyName::find()
//        ->select([
//            PropertyName::tableName() . '.id', PropertyName::tableName() . '.name',
//        ])
    ->andWhere(['type' => PropertyName::TYPE_SELECTIVE_VARIANT])
    ->andWhere(['in', 'shop_id', [1, Yii::$app->shop->getId()]])
    ->all();

if (empty($selectiveProperties)) {
    echo '<div class="row"><div class="col-sm">متغییری برای تغییر قیمت موجود نیست </div></div>';
} else {
    $propertyAssignVariant = new ProductPropertyAssignVariant();
    echo '<div class="row accordionable" id="property-price-grid">';
    foreach ($selectiveProperties as $key => $property) {
        ?>
        <div class="col-sm">
            <?= $form->field($propertyAssignVariant, 'property_info[' . $property->id . '][]')->dropDownList(ArrayHelper::map($property->propertySelectiveValues, 'id', 'value'), ['data-name' => 'property', 'data-property-id' => $property->id])->label($property->name); ?>
        </div>
        <?php
    }
    ?>
    <div class="col-sm-2">
        <?= $form->field($propertyAssignVariant, 'price[]')->textInput(['data-name' => 'price']); ?>
    </div>
    <div class="col-sm-2">
        <?= $form->field($propertyAssignVariant, 'stock[]')->textInput(['data-name' => 'stock']); ?>
    </div>
    <div class="col-sm-1 align-bottom"><a class="btn btn-block btn-danger text-white" id="remover">
            <i class="fas fa-minus"></i>
        </a></div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <a class="btn btn-block btn-success text-white" id="cloner" data-clone="property-price-grid">
                <i class="fas fa-plus"></i>
                افزودن قیمت
            </a>
        </div>
    </div>
    <?php
}
?>
    </div>

<?php
$js = <<<JS
$("#cloner").click(function() {
    var sample = $('#'+ $(this).data('clone'));
    var _clone = sample.clone();
    _clone.attr("id", "").addClass("cloned");
    _clone.insertBefore($(this).parents('.row:first'));
})

$(document.body).on('click', '#remover', function() {
  $(this).parents('.row:first').remove();
})

$(document.body).on('click', '#collapser', function() {
  $(this).parents('.row:first').toggleClass("collapsed");
})

JS;
$this->registerJs($js);

$variantAssign = ProductPropertyAssignVariant::find()
    ->andWhere(['product_id' => $model->id])
    ->all();

$defautlValueJs = "";
foreach ($variantAssign as $assing){
    $propertyInfo = json_decode($assing->property_info, true);
    $defautlValueJs .= ' $("#cloner").trigger("click"); ';
    $defautlValueJs .= "
        var _p = $('#property-price-grid').parent();
        var _current = _p.find('.cloned:last');
        _current.find('[data-name=price]').val('$assing->price');
        _current.find('[data-name=stock]').val('$assing->stock');
        
    ";
    if(is_array($propertyInfo)){
        foreach ($propertyInfo as $ppid =>  $ppValue){
            $defautlValueJs .= "_current.find('[data-name=property][data-property-id=$ppid]').val('$ppValue');";
        }
    }
}
$this->registerJs($defautlValueJs);
$this->registerCss('
#property-price-grid{display:none}
.accordionable .fa-custome-arrow:before{ content: "\f107"}
.accordionable .content {display:none}
.accordionable.collapsed .fa-custome-arrow:before{ content: "\f106" !important}
.accordionable.collapsed .content {display:block !important}

');
