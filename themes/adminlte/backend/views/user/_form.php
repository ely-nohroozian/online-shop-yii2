<?php

use common\models\group\Group;
use common\models\Main;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Url;
use yii\web\JsExpression;
use \common\components\FileManager;

/* @var $this yii\web\View */
/* @var $model common\models\User */
/* @var $form yii\widgets\ActiveForm */
?>

<?php
$groups = ArrayHelper::map(Group::find()->where(['status' => Main::STATUS_ACTIVATE])->all(), 'id', 'title');
$selectedGroups = "";
if (!$model->isNewRecord) {
//    $selectedGroups = ArrayHelper::map($model->getOnSaleProducts()->all(), 'id', 'group_id');
}
?>
<div class="user-form">


    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
        <div class="col-md-2">
            <img class="img-thumbnail" src="<?= $model->avatarImage ?>">
        </div>
        <div class="col-md-10">
            <?= $form->field($model, 'avatar')->fileInput() ?>
        </div>
    </div>
    <div class="row mt-2">

        <div class="col-md-6">
            <?= $form->field($model, 'username')->textInput() ?>
        </div>
        <div class="col-md-6">
            <?php
            /*
            ?>
            <?= $form->field($model, 'groups')->widget(Select2::classname(), [
                'data' => $groups,
                'options' => ['multiple' => true, 'placeholder' => 'جست و جوی گروه', 'dir' => 'rtl', 'value' => $selectedGroups],
                'pluginOptions' => [
                    'allowClear' => true,
                ],
            ]);
            */
            ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'family')->textInput() ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'mobile')->textInput(['maxlength' => true]) ?>
        </div>
        <?php /*
        <div class="col-md-6">
            <?= $form->field($model, 'role')->dropDownList($model->getRoles()) ?>
        </div>
         */ ?>
        <div class="col-md-6">
            <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
        </div>
    </div>
    <div class="row">

    </div>

    <div class="form-group">
        <?= Html::submitButton('ذخیره', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
