<?php
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
?>
<main class="profile-user-page default">
    <div class="container">
        <div class="row">
            <div class="profile-page col-xl-12 col-lg-12 col-md-12 order-2">
                <div class="row">
                    <div class="col-12">
                        <div class="col-12">
                            <h1 class="title-tab-content">ثبت آدرس </h1>
                        </div>
                        <div class="content-section default">
                            <?php $form = ActiveForm::begin(['id' => 'address-form' , 'class' => 'form-account']); ?>

                                <div class="row">
                                    <div class="col-sm-12 col-md-6">
                                        <?= $form->field($model, 'title')->textInput(); ?>

                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <?= $form->field($model, 'receiver')->textInput(); ?>

                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                            <?= $form->field($model, 'province')->widget(\kartik\select2\Select2::classname(), [
                                                'data' => \yii\helpers\ArrayHelper::map(\common\models\general\Province::find()->orderBy('name asc')->all(), 'id', 'name'),
                                                'options' => ['placeholder' => 'انتخاب کنید'],
                                            ])->label();
                                            ?>
                                        </div>
                                    <div class="col-sm-12 col-md-6">

                                            <?php
                                            echo $form->field($model, 'city_id')->widget(\kartik\depdrop\DepDrop::classname(), [

                                                'options' => ['placeholder' => 'انتخاب کنید'],
                                                'type' => \kartik\depdrop\DepDrop::TYPE_SELECT2,
                                                'select2Options' => ['pluginOptions' => ['allowClear' => true]],
                                                'pluginOptions' => [
                                                    'depends' => ['address-province'],
                                                    'initialize' => true,
                                                    'url' => \yii\helpers\Url::to(['address/citylist']),
                                                    'loadingText' => Yii::t('app', 'Loading'),
                                                    'params' => ['selectedcity']
                                                ]
                                            ])->label();
                                            ?>
                                        </div>
                                    <div class="col-sm-12 col-md-6">
                                        <?= $form->field($model, 'postalcode')->textInput(); ?>

                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <?= $form->field($model, 'phone')->textInput(); ?>

                                    </div>

                                    <div class="col-sm-12 col-md-6">
                                        <?= $form->field($model, 'address')->textarea(); ?>

                                    </div>

                                </div>

                                <div class="col-12 text-center">
                                    <?= Html::submitButton('ذخیره', ['class' => 'btn btn-default btn-lg', 'name' => 'submit-button']) ?>

                                </div>
                                <?php ActiveForm::end(); ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>