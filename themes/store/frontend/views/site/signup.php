<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

?>
<style>
    .help-block {
        color: red !important;
    }
</style>
<div class="wrapper default">
    <div class="container">
        <div class="row">
            <div class="main-content col-12 col-md-7 col-lg-5 mx-auto">
                <div class="account-box">
                    <a href="#" class="logo">
                        <img src="media/img/logo.png" alt="">
                    </a>
                    <div class="account-box-title text-right">ورود به <?= Yii::$app->shop->getName() ?></div>
                    <div class="account-box-content">
                        <?php $form = ActiveForm::begin(['id' => 'signup-form', 'class' => 'form-account']); ?>

                        <div class="form-account-title">شماره موبایل</div>

                            <?= $form->field($model, 'username')->textInput(['class' => 'input-field  text-center', 'placeholder' => "شماره موبایل خود را وارد نمایید"])->label('') ?>

                            <?= $form->field($model, 'captcha')->widget(\yii\captcha\Captcha::className()  ,['options' => ['class' => 'input-field']]) ?>

                        <div class="form-account-row form-account-submit">
                            <div class="form-group">
                                <?= Html::submitButton('مرحله بعد ' .
                                    '<i class="fa fa-sign-in"></i>', ['class' => 'dk-btn dk-btn-info', 'name' => 'login-button']) ?>
                            </div>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>
                    <div class="account-box-footer">
                        <span>قبلا عضو شدید ؟</span>
                        <a href="<?=Url::to(['site/login'])?>" class="btn-link-border">ورود به
                            <?= Yii::$app->shop->getName() ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="mini-footer">
        <nav>
            <div class="container">
                <ul class="menu">
                    <li>
                        <a href="#">درباره دیجی کالا</a>
                    </li>
                    <li>
                        <a href="#">فرصت‌های شغلی</a>
                    </li>
                    <li>
                        <a href="#">تماس با ما</a>
                    </li>
                    <li>
                        <a href="#">همکاری با سازمان‌ها</a>
                    </li>

                </ul>
            </div>
        </nav>
        <div class="copyright-bar">
            <div class="container">
                <p>
                    استفاده از مطالب فروشگاه اینترنتی دیجی کالا فقط برای مقاصد غیرتجاری و با ذکر منبع بلامانع است.
                    کلیه حقوق این سایت متعلق
                    به شرکت نوآوران فن آوازه (فروشگاه آنلاین دیجی کالا) می‌باشد.
                </p>
            </div>
        </div>
    </footer>
</div>