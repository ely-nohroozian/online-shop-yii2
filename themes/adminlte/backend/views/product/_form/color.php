<?php

use common\models\CategoryProperty;
use common\models\property\PropertyColorValue;
use common\models\property\PropertyName;
use \yii\bootstrap\Html;
use \kartik\select2\Select2;
use \yii\helpers\ArrayHelper;
use common\models\property\PropertySelectiveValue;
use yii\web\JsExpression;
use yii\helpers\Url;
use \common\models\property\ProductPropertyAssign;
use common\models\property\PropertyAddedPrice;


// List tamame rangha
$colorList = PropertyName::find()
    ->select([
        PropertyColorValue::tableName() . '.id',
        'color_id' => PropertyColorValue::tableName() . '.id',
        PropertyColorValue::tableName() . '.value',
        'text' => PropertyColorValue::tableName() . '.value',
        PropertyColorValue::tableName() . '.code',
    ])
    ->innerJoin(CategoryProperty::tableName(), CategoryProperty::tableName() . ".property_id = " . PropertyName::tableName() . '.id')
    ->innerJoin(PropertyColorValue::tableName(), PropertyColorValue::tableName() . ".property_id = " . PropertyName::tableName() . '.id')
    ->where(['type' => PropertyName::TYPE_COLOR])
    ->andWhere(['in', 'shop_id', [1, Yii::$app->shop->getId()]])
    ->andWhere(['in', 'category_id', array_keys(Yii::$app->shop->getShopCategory())])
    ->indexBy('id')
    ->asArray()
    ->all();


$colorPropertyUrl = Url::to(['property/get-shop-color']);

$colorProperty = PropertyName::find()
    ->select([
        PropertyName::tableName() . '.id', PropertyName::tableName() . '.name',
    ])
    ->innerJoin(CategoryProperty::tableName(), CategoryProperty::tableName() . ".property_id = " . PropertyName::tableName() . '.id')
    ->where(['type' => PropertyName::TYPE_COLOR])
    ->andWhere(['in', 'shop_id', [1, Yii::$app->shop->getId()]])
    ->andWhere(['in', 'category_id', array_keys(Yii::$app->shop->getShopCategory())])
    ->asArray()
    ->one();

$addedPrice = ProductPropertyAssign::find()
    ->select(['property_value_id', 'new_price', 'color_id' =>'value'])
    ->innerJoin(PropertyAddedPrice::tableName(), PropertyAddedPrice::tableName() . ".property_assign_id = " . ProductPropertyAssign::tableName() . ".id")
    ->innerJoin(PropertySelectiveValue::tableName(), PropertySelectiveValue::tableName() . ".id = " . ProductPropertyAssign::tableName() . ".property_value_id")
    ->andWhere(['product_id' => $model->id])
    ->asArray()
    ->indexBy('color_id')
    ->all();

if(empty($addedPrice)){
    $selectedColor = ProductPropertyAssign::find()
        ->select(['color_id' =>'value'])
        ->innerJoin(PropertySelectiveValue::tableName(), PropertySelectiveValue::tableName() . ".id = " . ProductPropertyAssign::tableName() . ".property_value_id")
        ->andWhere(['product_id' => $model->id])
        ->andWhere([ProductPropertyAssign::tableName().'.property_id' => PropertyName::PROPERTY_COLOR_ID])
        ->asArray()
        ->indexBy('color_id')
        ->all();

    if(!empty($selectedColor)){
        $selectedColor = array_keys($selectedColor);
    }else{
        $selectedColor = [];
    }

}

$ajaxColor = [];
foreach ($addedPrice as $key => $data) {
//    $ajaxColor
//    $("#user-city_id").select2('data', {id: 5556, text: 'MyLabel'});
    $colorInfo = isset($colorList[$data['color_id']]) ? $colorList[$data['color_id']] : [];
    if(!empty($colorInfo)){
        $JS=<<<JS
        var colorSelector_{$key} = $("[data-colorSelectNo=$key]");
        var colorId = {$data['color_id']};
        $.ajax({
            type: 'GET',
            url: '$colorPropertyUrl&id=' + colorId,
        }).then(function (data) {
            // create the option and append to Select2
            $.each(data.results, function(i, v) {
             var option = new Option(v.text, v.id, true, true);
             colorSelector_{$key}.append(option);
            })
            colorSelector_{$key}.trigger('change');
        });
JS;


//        $ajaxColor[] = "$(\"[data-colorSelectNo=$key]\").select2( {data : " . json_encode($colorInfo) . "});";
        $ajaxColor[] = $JS;

    }

}
$this->registerJs(implode(";", $ajaxColor));

/*
if(!empty($selectedColor)){
    $list = "'".implode("','",$selectedColor)."'";
    $JS=<<<JS
    $('#simple_color_multiple').val([$list]);
    $('#simple_color_multiple').trigger('change');
JS;
    $this->registerJs($JS);
}
*/
?>

    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info" role="alert">
                مدیر محترم ؛ در صورتی که رنگ بندی در قیمت محصول شما تاثیر دارد گزینه تاثیر بر قیمت را انتخاب کنید؛
            </div>
        </div>
    </div>

    <div class="form-check">
        <?= Html::checkbox('color-money-effect',  (int) !empty($addedPrice), ['id' => 'color-money']); ?>
        <label class="form-check-label" for="defaultCheck1">
            رنگ بندی این محصول بر قیمت محصول تاثیر دارد
        </label>
    </div>


    <div class="row">

        <div id="money-effect-collor" class="col-md-12 <?= empty($addedPrice) ? 'd-none' : '' ?>">
            <?php
            if ($model->isNewRecord) {
                $productPropertyAssign = new \common\models\property\ProductPropertyAssign();
                $property_added_price = new \common\models\property\PropertyAddedPrice();
            } else {
                $productPropertyAssign = new \common\models\property\ProductPropertyAssign();
                $property_added_price = new \common\models\property\PropertyAddedPrice();
            }
            if (!empty($colorProperty)) {
                $colors = \common\models\property\PropertyColorValue::find()->where(['property_id' => $colorProperty['id']])->indexBy('id')->all();

                $defaultOption = [
                    'placeholder' => 'انتخاب رنگ',
                    'dir' => 'rtl',
                    ];
                if (!empty($colors)) {
                    foreach ($colors as $key => $color) {
                        $currentColorValue = null;
                        $currentPriceValue = null;
                        $option = $defaultOption;
                        if (isset($addedPrice[$key])) {
                            $option['data-colorSelectNo'] = $key;
                            $currentPriceValue = $addedPrice[$key]['new_price'];
                        }

                        ?>
                        <div class="row">
                            <div class="col-md-3">
                                <?= $form->field($productPropertyAssign, 'property_id[colorprice][' . $key . ']')->widget(Select2::classname(), [
                                    'options' => $option,
                                    'pluginOptions' => [
                                        'ajax' => [
                                            'url' => $colorPropertyUrl,
                                            'dataType' => 'json',
                                            'data' => new JsExpression('function(params) { return {q:params.term}; }')
                                        ],
                                        'allowClear' => true,
                                        'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
                                        'templateResult' => new JsExpression('function(data){ console.log(data); return "<span class=\"color-selector\"><span style=\"background-color: #"+data.code+"\"></span>"+data.value+"</div>"}'),
                                        'templateSelection' => new JsExpression('function(data){ console.log(data); if(data.code == undefined){return data.text;} return "<span class=\"color-selector\"><span style=\"background-color: #"+data.code+"\"></span>"+data.value+"</div>"}'),
                                    ],
                                ])->label('رنگ');
                                ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($property_added_price, 'new_price[' . $key . ']')->textInput(['value' => $currentPriceValue])->label('قیمت جدید'); ?>
                            </div>
                        </div>

                    <?php }
                }
            } ?>
        </div>
        <div id="money-not-effect-collor" class="col-md-12 <?= empty($addedPrice) ? '' : 'd-none' ?>">
            <?php
            $productPropertyAssign = new \common\models\property\ProductPropertyAssign();

            if (!empty($colorProperty)) {
                $colors = \common\models\property\PropertyColorValue::find()->where(['property_id' => $colorProperty['id']])->all();
                if (!empty($colors)) {
                    //foreach ($colors as $color)

                    {


                        ?>
                        <div class="row">
                            <div class="col-md-12">
                                <?= $form->field($productPropertyAssign, 'property_id[color][]')->widget(Select2::classname(), [
                                    'data' => ArrayHelper::map($colorList, 'id', 'text'),
                                    'options' => [
                                        'multiple' => 'multiple',
                                        'placeholder' => 'انتخاب رنگ',
                                        'dir' => 'rtl',
                                        'value' => $selectedColor,
                                        'id' => 'simple_color_multiple'

                                    ],
                                    'pluginOptions' => [

                                        'ajax' => [
                                            'url' => $colorPropertyUrl,
                                            'dataType' => 'json',
                                            'data' => new JsExpression('function(params) { return {q:params.term}; }')
                                        ],
                                        'allowClear' => true,
                                        'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
                                        'templateResult' => new JsExpression('function(data){  if(data.code == undefined){return data.text;} return "<span class=\"color-selector\"><span style=\"background-color: #"+data.code+"\"></span>"+data.value+"</div>"}'),
                                        'templateSelection' => new JsExpression('function(data){ if(data.code == undefined){return data.text;} return "<span class=\"color-selector\"><span style=\"background-color: #"+data.code+"\"></span>"+data.value+"</div>"}'),
                                    ],
                                ])->label('رنگ');;
                                ?>
                            </div>
                        </div>

                    <?php }
                }
            } ?>
        </div>
        <?= Html::a(Html::button('<i class="fa fa-plus"></i>' . 'اضافه کردن رنگ', ['class' => 'btn btn-rounded btn-info mt-5 mb-5']), \yii\helpers\Url::to(['property/create'])) ?>
    </div>


<?php
$colorEffectJs = <<< JS
$(document).ready(function() {
    $('.color-multiple').select2();
    $('#color-money').change(function() {
        console.log($(this).is(':checked'))
        if ($(this).is(':checked')) {
            $("#money-not-effect-collor").addClass("d-none");
            $("#money-effect-collor").removeClass("d-none");
        }else {
            $('.color-multiple').select2();
            $("#money-not-effect-collor").removeClass("d-none");
            $("#money-effect-collor").addClass("d-none");
        }
  });
    
});
JS;



$this->registerJs($colorEffectJs);


$formatJs = <<< 'JS'
var formatRepo = function (repo) {
    console.log(repo)
    return ;
    if (repo.loading) {
        return repo.text;
    }
    var markup =
'<div class="row">' + 
    '<div class="col-sm-5">' +
        '<img src="' + repo.owner.avatar_url + '" class="img-rounded" style="width:30px" />' +
        '<b style="margin-left:5px">' + repo.full_name + '</b>' + 
    '</div>' +
    '<div class="col-sm-3"><i class="fa fa-code-fork"></i> ' + repo.forks_count + '</div>' +
    '<div class="col-sm-3"><i class="fa fa-star"></i> ' + repo.stargazers_count + '</div>' +
'</div>';
    if (repo.description) {
      markup += '<p>' + repo.description + '</p>';
    }
    return '<div style="overflow:hidden;">' + markup + '</div>';
};
var formatRepoSelection = function (repo) {
    console.log(repo)
    return repo.full_name || repo.text;
}
JS;

// Register the formatting script
$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

// script to parse the results into the format expected by Select2
$resultsJs = <<< JS
function (data, params) {
    params.page = params.page || 1;
    return {
        results: data.items,
        pagination: {
            more: (params.page * 30) < data.total_count
        }
    };
}
JS;

$css = <<<CSS
.color-selector {
    background-repeat: no-repeat;
    background-size: 10% 100%;
    padding-right: 35px;
    text-align: right;
    direction: rtl;
    position: relative;
}
.color-selector span {
    position: absolute;
    top: 0;
    left: 0;
    bottom: 0;
    right: 0;
    width: 30px;
    border :1px solid #ccc
}
CSS;
$this->registerCss($css);;