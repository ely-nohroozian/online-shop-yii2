<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\Shop */
/* @var $form yii\widgets\ActiveForm */
?>
<?php

$dataList = \common\models\User::find()
    //->leftJoin('shop' , \common\models\Shop::tableName().'.user_id='.\common\models\User::tableName().'.id')
    ->where(['role' => [\common\models\User::ROLE_Seller ,\common\models\User::ROLE_ADMIN]])
    //->andWhere( ['!=' , \common\models\User::tableName().'.id' , \common\models\Shop::tableName().'.user_id'])
    ->all();
$data = \yii\helpers\ArrayHelper::map($dataList, 'id', 'username');

$templates = \yii\helpers\ArrayHelper::map(\common\models\template\Template::findAll(['status' => \common\models\Main::STATUS_ACTIVE]), 'id', 'title');

$categories = \yii\helpers\ArrayHelper::map(\common\models\Category::find()->where(['parent_id' => null])->all(), 'id', 'name')
?>
<div class="shop-form">


    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'categories')->widget(\kartik\select2\Select2::classname(), [
                'data' => $categories,
                'options' => ['placeholder' => 'انتخاب دسته بندی', 'dir' => 'rtl','multiple' => true],
                'pluginOptions' => [
                    'allowClear' => true,
                    'tags' => true
                ],
            ])->label() ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'status')->dropDownList($model->getStatuses()) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'user_id')->widget(\kartik\select2\Select2::classname(), [
                'data' => $data,
                'options' => ['placeholder' => 'انتخاب کاربر', 'dir' => 'rtl'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ])->label() ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'template_id')->widget(\kartik\select2\Select2::classname(), [
                'data' => $templates,
                'options' => ['placeholder' => 'انتخاب قالب', 'dir' => 'rtl'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ])->label() ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'url')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>
        </div>


    </div>
    <div class="row">

        <div class="col-md-6">
            <?= $form->field($model, 'province')->widget(\kartik\select2\Select2::classname(), [
                'data' => \yii\helpers\ArrayHelper::map(\common\models\general\Province::find()->orderBy('name asc')->all(), 'id', 'name'),
                'options' => ['placeholder' => 'انتخاب کنید'],
            ])->label();
            ?>
        </div>

        <div class="col-md-6 ">
            <?php
            echo $form->field($model, 'city_id')->widget(\kartik\depdrop\DepDrop::classname(), [

                'options' => ['placeholder' => 'انتخاب کنید'],
                'type' => \kartik\depdrop\DepDrop::TYPE_SELECT2,
                'select2Options' => ['pluginOptions' => ['allowClear' => true]],
                'pluginOptions' => [
                    'depends' => ['shop-province'],
                    'initialize' => true,
                    'url' => \yii\helpers\Url::to(['shop/citylist']),
                    'loadingText' => Yii::t('app', 'Loading'),
                    'params' => ['selectedcity']
                ]
            ])->label();
            ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'insta_link')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'telegram_link')->textInput(['maxlength' => true]) ?>
        </div>
    </div>


    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'address')->textarea() ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'description')->textarea() ?>
        </div>
    </div>


    <div class="form-group">
        <?= Html::submitButton('ذخیره', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
