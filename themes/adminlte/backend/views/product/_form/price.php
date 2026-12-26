<?php

use common\models\CategoryProperty;
use common\models\property\PropertyName;
use \yii\bootstrap\Html;
use \yii\helpers\Url;
use \kartik\select2\Select2;
use \common\models\property\PropertySelectiveValue;
use \yii\helpers\ArrayHelper;
$propertyListUrl = Url::to(['property/get-selective-shop-property']);

$js = <<<JS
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
            PropertyName::tableName() . '.id',PropertyName::tableName() . '.name',
    ])
    ->innerJoin(CategoryProperty::tableName(), CategoryProperty::tableName().".property_id = ".PropertyName::tableName() . '.id')
    ->where(['type' => PropertyName::TYPE_SELECTIVE])
    ->andWhere(['in', 'shop_id', [1, Yii::$app->shop->getId()]])
    ->andWhere(['in', 'category_id', array_keys(Yii::$app->shop->getShopCategory())])
    ->asArray()
    ->all();

?>

<div class="row" id="propertyRow">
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
                        name="{{name}}"
                >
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
    if (!empty($selectiveProperties) ) {
        {
             ?>

                    <div class="col-md-4">
                        <?= $form->field($productPropertyAssign, 'property_id[]')->widget(Select2::classname(), [
                            'data' => ArrayHelper::map($selectiveProperties, 'id', 'name'),
                            'options' => [
                                'placeholder' => 'انتخاب ویزگی',
                                'dir' => 'rtl',
                                'id' => 'property_'.rand(100,999),
                            ],
                            'pluginOptions' => [
                                'allowClear' => true
                            ],
                        ])->label("ویژگی") ?>
                    </div>
            <div class="col-md-4">
                <?= $form->field($productPropertyAssign, 'property_id[]')->widget(Select2::classname(), [

                    'options' => [
                        'placeholder' => 'انتخاب دسته بندی',
                        'dir' => 'rtl',
                        'id' => 'property_'.rand(100,999),
                    ],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ])->label('مقدار') ?>
            </div>
                <div class="col-md-4">
                    <?= $form->field($productPropertyAssign, 'property_id[]')->widget(Select2::classname(), [

                        'options' => [
                            'placeholder' => 'انتخاب دسته بندی',
                            'dir' => 'rtl',
                            'id' => 'property_'.rand(100,999),
                        ],
                        'pluginOptions' => [
                            'allowClear' => true
                        ],
                    ])->label('قیمت') ?>
                </div>
            <?php
        }
    } ?>
    <div class="col-md-12">
        <?= Html::a(Html::button('<i class="fa fa-plus"></i>' . 'اضافه کردن ویژگی محصول', ['class' => 'btn btn-rounded btn-info mt-5 mb-5']), \yii\helpers\Url::to(['property/create'])) ?>
    </div>
</div>