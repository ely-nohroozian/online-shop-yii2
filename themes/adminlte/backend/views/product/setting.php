<?php

use yii\helpers\Html;
use kartik\form\ActiveForm;
use kartik\file\FileInput;
use themes\adminlte\template\Html as TemplateHTML;
use \common\models\property\PropertyName;
use \common\models\CategoryProperty;
use \yii\helpers\ArrayHelper;
use \kartik\select2\Select2;
use \common\settings\shop\Product as ProductSetting;

/* @var $this yii\web\View */
/* @var $model common\models\product\Product */
/* @var $form yii\widgets\ActiveForm */


$selectiveProperties = PropertyName::find()
    ->select([
        PropertyName::tableName() . '.id', PropertyName::tableName() . '.name',
    ])
    ->innerJoin(CategoryProperty::tableName(), CategoryProperty::tableName() . ".property_id = " . PropertyName::tableName() . '.id')
    ->where(['type' => PropertyName::TYPE_SELECTIVE])
   // ->andWhere(['in', 'shop_id', [1, \Yii::$app->shop->getId()]])
   // ->andWhere(['in', 'category_id', array_keys(\Yii::$app->shop->getShopCategory())])
    ->asArray()
    ->all();
?>



<?php $form = ActiveForm::begin();
?>
<article class="product">
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'name[watermark][]')->fileInput([
                'maxlength' => true,
                'multiple' => true,
            ])->label('watermark') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'name[watermark_position]')->textInput([
                'value' => ProductSetting::getConfig('watermark_position')
            ])->label('position')?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'name[watermark_opacity]')->textInput([
                'value' => ProductSetting::getConfig('watermark_opacity')
            ])->label('opacity') ?>
        </div>
        <div class="col-md-6">

            <?=
            $form->field($model, 'name[active_filter]')->widget(Select2::classname(), [
                'data' => ArrayHelper::map($selectiveProperties, 'id','name'),
                'options' => [
                        'multiple' => 'multiple',
                    'value' => ProductSetting::getConfig('active_filter')
                ],
            ])->label('ویژگی های قابل جستجو')
            ?>
        </div>
        <div class="col-md-6">
            <?=
            $form->field($model, 'name[top_property]')->widget(Select2::classname(), [
                'data' => ArrayHelper::map($selectiveProperties, 'id','name'),
                'options' => [
                        'multiple' => 'multiple',
                    'value' => ProductSetting::getConfig('top_property')
                ],
            ])->label('ویژگی های برتر')
            ?>
        </div>
    </div>


</article>
<input type="submit">
<?php ActiveForm::end(); ?>


