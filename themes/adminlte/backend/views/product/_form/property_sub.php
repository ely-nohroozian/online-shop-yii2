<?php

use common\models\CategoryProperty;
use common\models\property\PropertyName;
use \yii\bootstrap\Html;
use \yii\helpers\Url;
use \kartik\select2\Select2;
use \common\models\property\PropertySelectiveValue;
use \yii\helpers\ArrayHelper;
use common\models\property\ProductPropertyAssign;


$selectiveProperties = PropertyName::find()
    ->select([
        PropertyName::tableName() . '.id', PropertyName::tableName() . '.name', 'parent_id',
    ])
    ->innerJoin(CategoryProperty::tableName(), CategoryProperty::tableName() . ".property_id = " . PropertyName::tableName() . '.id')
    ->where(['type' => PropertyName::TYPE_SELECTIVE])
   // ->andWhere(['in', 'shop_id', [1, Yii::$app->shop->getId()]])
   // ->andWhere(['in', 'category_id', array_keys(Yii::$app->shop->getShopCategory())])
    ->andWhere([PropertyName::tableName().'.parent_id' => $parent_id])
    ->asArray()
    ->all();


?>

<div class="row">
    <div class="col-md-12">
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

    </div>

</div>
