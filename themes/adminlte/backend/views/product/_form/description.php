<?php

use common\models\CategoryProperty;
use common\models\property\PropertyName;
use \yii\bootstrap\Html;
use dosamigos\ckeditor\CKEditor;
use \common\models\property\PropertyTextValue;

$textProperties = PropertyName::find()
    ->select([
        PropertyName::tableName() . '.id',PropertyName::tableName() . '.name',
    ])
    ->innerJoin(CategoryProperty::tableName(), CategoryProperty::tableName().".property_id = ".PropertyName::tableName() . '.id')
    ->where(['type' => PropertyName::TYPE_TEXT])
    ->andWhere(['in', 'shop_id', [1, Yii::$app->shop->getId()]])
    ->andWhere(['in', 'category_id', array_keys(Yii::$app->shop->getShopCategory())])
    ->asArray()
    ->all();
$defaultValue =  PropertyTextValue::find()->andWhere(['product_id' => $model->id])->indexBy('property_id')->all();;
$TextPropertyModel = new PropertyTextValue();

?>
<div class="row">

    <div class="col-md-12">
        <?= $form->field($model, 'short_description')->widget(CKEditor::className(), [
            'options' => ['rows' => 6, ],
            'preset' => 'full',
            'clientOptions' => ['contentsLangDirection'=>'rtl']
        ]) ?>
    </div>

    <div class="col-md-12">
        <?= $form->field($model, 'description')->widget(CKEditor::className(), [
            'options' => ['rows' => 6, ],
            'preset' => 'full',
            'clientOptions' => ['contentsLangDirection'=>'rtl']
        ]) ?>
    </div>
    <?php

    if (!empty($textProperties)) {

        foreach ($textProperties as $textProperty) { ?>
            <div class="col-md-12">
                <div class="form-group  has-success">
                    <?php
                    $value = isset($defaultValue[$textProperty['id']])?$defaultValue[$textProperty['id']]['value']:"";
                    echo $form->field($TextPropertyModel, 'value['.$textProperty['id'].']')->widget(CKEditor::className(), [
                        'options' => ['rows' => 6, 'value' => $value],
                        'preset' => 'full'
                    ])->label($textProperty['name']) ?>
                </div>
            </div>

        <?php }
        ?>


    <?php } ?>
    <?= Html::a(Html::button('<i class="fa fa-plus"></i>' . 'اضافه کردن نقد و بررسی', ['class' => 'btn btn-rounded btn-info mt-5 mb-5']), \yii\helpers\Url::to(['property/create'])) ?>
</div>