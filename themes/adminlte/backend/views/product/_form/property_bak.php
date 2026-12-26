<?php

use common\models\CategoryProperty;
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

$selectiveProperties = PropertyName::find()
    ->select([
        PropertyName::tableName() . '.id', PropertyName::tableName() . '.name', 'parent_id',
    ])
    ->innerJoin(CategoryProperty::tableName(), CategoryProperty::tableName() . ".property_id = " . PropertyName::tableName() . '.id')
    ->where(['type' => PropertyName::TYPE_SELECTIVE])
    ->andWhere(['in', 'shop_id', [1, Yii::$app->shop->getId()]])
    ->andWhere(['in', 'category_id', array_keys(Yii::$app->shop->getShopCategory())])
    ->asArray()
    ->all();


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


        <?php
        $productPropertyAssign = new \common\models\property\ProductPropertyAssign();

        $assigned = ProductPropertyAssign::find()
            ->andWhere(['product_id' => $model->id])
            ->all();

        $defaultValue = [];
        foreach ($assigned as $as) {
            $defaultValue[$as['property_id']][] = $as['property_value_id'];
        }

        ?>

            <?php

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
            <div class="addProperty">
                    <i class="fa fa-plus"></i>
                    اضافه کردن ویژگی محصول
                </div>




    </div>
<!--    <div class="col-md-12">-->
<!--        --><?//= Html::a(Html::button('<i class="fa fa-plus"></i>' . 'اضافه کردن ویژگی محصول', ['class' => 'btn btn-rounded btn-info mt-5 mb-5']), \yii\helpers\Url::to(['property/create'])) ?>
<!--    </div>-->
</div>

<style>
    .addProperty{
        padding: 10px;border: dashed 1px #ccc;background: #eee; cursor: pointer
    }
    .addProperty:hover{
        background: #ddd;
    }

</style>