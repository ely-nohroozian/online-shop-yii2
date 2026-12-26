<?php
use \common\settings\Shop as ShopSetting;
use yii\helpers\Html;
use kartik\form\ActiveForm;
use kartik\file\FileInput;
use themes\adminlte\template\Html as TemplateHTML;

/* @var $this yii\web\View */
/* @var $model common\models\product\Product */
/* @var $form yii\widgets\ActiveForm */
?>
<?php $form = ActiveForm::begin();
?>
<article class="product">
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'name[logo]')->fileInput([
                'maxlength' => true,
            ])->label('لوگو') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'name[instagram]')->textInput([
                'maxlength' => true,
                'value' => ShopSetting::getConfig('instagram')
            ])->label('instagram') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'name[telegram]')->textInput([
                'maxlength' => true,
                'value' => ShopSetting::getConfig('telegram')
            ])->label('telegram') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'name[twitter]')->textInput([
                'maxlength' => true,
                'value' => ShopSetting::getConfig('twitter')
            ])->label('twitter') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'name[linkedin]')->textInput([
                'maxlength' => true,
                'value' => ShopSetting::getConfig('linkedin')
            ])->label('linkedin') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'name[whatsapp]')->textInput([
                'maxlength' => true,
                'value' => ShopSetting::getConfig('whatsapp')
            ])->label('whatsapp') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'name[wallet_expiration_period]')->textInput([
                'maxlength' => true,
                'value' => ShopSetting::getConfig('wallet_expiration_period')
            ])->label('wallet expiration period') ?>
        </div>
        <div class="col-md-6">
            <div style="height: 300px"><?= \backend\widgets\MapWidget::widget([
                    'form' => $form,
                    'model' => $model,
                    'attribute' => 'name[latlng]',
                    'options' => [
                        'value' => ShopSetting::getConfig('latlng')
                    ]
                ]) ?></div>
        </div>
    </div>


</article>
<input type="submit">
<?php ActiveForm::end(); ?>


