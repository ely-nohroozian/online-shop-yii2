<?php

use themes\store\components\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;
?>

<div class="wrapper default">
    <div class="container">
        <div class="row">
            <div class="main-content col-12 col-md-7 col-lg-5 mx-auto">
                <div class="account-box">
                    <a href="#" class="logo">
                        <img src="media/img/logo.png" alt="">
                    </a>
                    <div class="account-box-title text-right">یادآوری رمز عبور</div>
                    <div class="account-box-content">
                        <?php $form = ActiveForm::begin(['id' => 'login-form', 'class' => 'form-account']); ?>
                        <div class="d-none">
                            <?= $form->field($model, 'referrer')->hiddenInput()->label(false); ?>
                            <input type="hidden" name="step" value="<?= $step ?>">
                        </div>


                        <div class="<?= ($step == "1") ? "d-block" : "d-none" ?>">
                            <div class="form-account-title">شماره موبایل</div>
                            <div class="form-account-row">
                                <?= $form->field($model, 'username')->textInput(['class' => 'input-field text-center', 'placeholder' => "شماره موبایل خود را وارد نمایید"])->label('') ?>
                            </div>
                            <div class="form-account-row form-account-submit">
                                <div class="form-group">
                                    <?= Html::submitButton('ارسال تایید  ' .
                                        '<i class="fa fa-sign-in"></i>', ['class' => 'dk-btn dk-btn-info', 'name' => 'login-button']) ?>
                                </div>
                            </div>
                        </div>
                        <div class="<?= ($step == 2) ? "d-block" : "d-none" ?>">
                            <div class="form-account-title"> کد تایید</div>
                            <div class="form-account-row">
                                <?= $form->field($model, 'code')->textInput(['class' => 'input-field text-center', 'placeholder' => "کد ارسالی را وارد نمایید"])->label('') ?>
                            </div>
                            <div class="form-account-row form-account-submit">
                                <div class="form-group">
                                    <?= Html::submitButton('تایید کد' .
                                        '<i class="fa fa-sign-in"></i>', ['class' => 'dk-btn dk-btn-info', 'name' => 'login-button']) ?>
                                </div>
                            </div>
                        </div>
                        <div class="<?= ($step == 3) ? "d-block" : "d-none" ?>">
                            <div class="form-account-title"> رمز جدید</div>
                            <div class="form-account-row">
                                <?= $form->field($model, 'password')->passwordInput(['class' => 'input-field text-center', 'placeholder' => "رمز جدید را وارد نمایید "])->label('') ?>
                            </div>
                            <div class="form-account-title"> تکرار رمز جدید </div>
                            <div class="form-account-row">
                                <?= $form->field($model, 're_password')->passwordInput(['class' => 'input-field text-center', 'placeholder' => "جهت اطمینان رمز را محددا وارد نمایید"])->label('') ?>
                            </div>
                            <div class="form-account-row form-account-submit">
                                <div class="form-group">
                                    <?= Html::submitButton('تغییر کلمه عبور' .
                                        '<i class="fa fa-sign-in"></i>', ['class' => 'dk-btn dk-btn-info', 'name' => 'login-button']) ?>
                                </div>
                            </div>
                        </div>


                        <?php ActiveForm::end(); ?>
                    </div>
                    <div class="account-box-footer">
                        <span>کاربر جدید هستید؟</span>
                        <a href="<?= Url::to(['site/signup']) ?>" class="btn-link-border">ثبت‌نام در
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