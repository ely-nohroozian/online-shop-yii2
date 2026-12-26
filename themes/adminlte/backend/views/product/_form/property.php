<?php

use common\models\CategoryProperty;
use common\models\property\PropertyCategory;
use common\models\property\PropertyName;
use \yii\bootstrap\Html;
use \yii\helpers\Url;
use \kartik\select2\Select2;
use \common\models\property\PropertySelectiveValue;
use \yii\helpers\ArrayHelper;
use common\models\property\ProductPropertyAssign;

$propertyListUrl = Url::to(['property/get-selective-shop-property']);

$js = <<<JS

    $('.addProperty').click(function(){
        var rand = Math.floor((Math.random() * 100) + 1);
        var _html = '<div class="row my-4 ">'+
                        '<div class="col-3">'+
                            '<input type="text" class="form-control" name="ProductPropertyAssign[d_property_name]['+rand+']" value="" >'+
                        '</div>'+
                        '<div class="col-9">'+
                           ''+
                           '<select multiple="multiple" class="form-control" name="ProductPropertyAssign[d_property_id]['+rand+'][]"><option>لطفا مفادیر مورد نظر خود را اضافه کنید</option></select>'+
                           ''+
                        '</div>'+
                    '</div>';
        _jElement = $(_html);
        _jElement.find('select').select2({tags: true});
        _jElement.insertBefore( $( this ) );

    });

//4a.function creation
    var slingshot = function (url, tplId, target) {
        $.getJSON(url, function(result) {
            var template = $(tplId).html();
            var stone = Handlebars.compile(template)(result.data);
            $(target).append(stone);
        });
  }
    //4b.function firing
    //slingshot('$propertyListUrl', '#tpl', '#propertyRow'); // since url = 'data.json' , we can use both notations.

JS;

$this->registerJs($js);

$propertyCategories = PropertyCategory::find()
    ->orderBy('name asc')
    ->andWhere(['shop_id' => Yii::$app->shop->getId()])
    ->all();


$productPropertyAssign = new \common\models\property\ProductPropertyAssign();

$assigned = ProductPropertyAssign::find()
    ->andWhere(['product_id' => $model->id])
    ->all();

$defaultValue = [];
foreach ($assigned as $as) {
    $defaultValue[$as['property_id']][] = $as['property_value_id'];
}

?>

<div class="row params" id="propertyRow">
    <div class="col-md-12">
        <!-- 3. Template -->
        <script id="tpl" type="text/template">
            {{#property}}
            <div class="col-md-6">
                <label>{{name}}</label>
                <div class="form-group  required has-success">
                    <select class="form-control"
                            multiple="multiple"
                            aria-required="true"
                            aria-invalid="false"
                            name="{{name}}">
                        <option value="">انتخاب کنید</option>
                        {{#values}}
                        <option value="{{id}}">{{value}}</option>
                        {{/values}}
                    </select>
                    <div class="help-block"></div>
                </div>
            </div>

            {{/property}}
        </script>

        <div id="accordion">



            <?php


        foreach ($propertyCategories as $key=> $propertyCategory ){
            ?>
            <div class="card">
                <div class="card-header">
                    <a class="card-link" data-toggle="collapse" href="#collapse<?=$key?>">
                        <h5><?=$propertyCategory->name?></h5>
                    </a>
                </div>
                <div id="collapse<?=$key?>" class="collapse show" data-parent="#accordion">
                    <div class="card-body">
                        <?=$this->render('property_sub', [
                            'productPropertyAssign' => $productPropertyAssign,
                            'assigned' => $defaultValue,
                            'defaultValue' => $defaultValue,
                            'parent_id' => $propertyCategory->id,
                            'form' => $form,
                        ]);
                        ?>
                    </div>
                </div>
            </div>

            <?php

        }

        ?>
            <div class="card">
                <div class="card-header">
                    <a class="card-link" data-toggle="collapse" href="#collapseEnd">
                        <h5>بدون دسته بندی</h5>
                    </a>
                </div>
                <div id="collapseEnd" class="collapse show" data-parent="#accordion">
                    <div class="card-body">
                        <?=$this->render('property_sub', [
                            'productPropertyAssign' => $productPropertyAssign,
                            'assigned' => $defaultValue,
                            'defaultValue' => $defaultValue,
                            'parent_id' => null,
                            'form' => $form,
                        ]);
                        ?>
                    </div>
                </div>
            </div> <!-- endcart -->
        </div>
<?php



        /*
        if (!empty($selectiveProperties)) {
            foreach ($selectiveProperties as $selectiveProperty) {

                $propertyValue = ArrayHelper::map(PropertySelectiveValue::find()
                    ->where(['property_id' => $selectiveProperty['id']])
                    ->all(), 'id', 'value');
                ?>

                <div class="form-group">
                    <label><?= $selectiveProperty['name'] ?></label>
                    <?php
                    $value = isset($defaultValue[$selectiveProperty['id']]) ? $defaultValue[$selectiveProperty['id']] : "";
                    echo $form->field($productPropertyAssign, 'property_id[' . $selectiveProperty['id'] . '][]')->widget(Select2::classname(), [
                        'data' => $propertyValue,
                        'options' => [
                            'placeholder' => 'انتخاب دسته بندی',
                            'dir' => 'rtl',
                            'multiple' => 'multiple',
                            'value' => $value,
                        ],
                        'pluginOptions' => [
                            'allowClear' => true,
                            'tags' => 'true'
                        ],
                    ])->label(false) ?>
                </div>
                <?php
            }
        } ?>
        */
        ?>
        <div class="addProperty">
            <i class="fa fa-plus"></i>
            اضافه کردن ویژگی محصول
        </div>

    </div>
</div>

<style>
    .addProperty {
        padding: 10px;
        border: dashed 1px #ccc;
        background: #eee;
        cursor: pointer
    }

    .addProperty:hover {
        background: #ddd;
    }

</style>