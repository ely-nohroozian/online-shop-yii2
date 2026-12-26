    <?php

use kartik\form\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

?>

    <div class="logRegHeader">
        <ul id="logTab">
            <li data-id="1">ورود</li>
        </ul>
    </div>
    <div class="logRegBody" data-id="1">
        <?php $form = ActiveForm::begin(['id' => 'login-form', 'class' => 'form-account']); ?>
        <h5>حساب کاربری </h5>
        <h6>جهت ورود و یا عضویت شماره همراه خود را وارد نمایید</h6>
        <?= Html::activeTextInput($LoginForm, 'username', ['class' => 'no-arrow', 'placeholder' => "شماره موبایل"]) ?>
        <?= Html::error($LoginForm, 'username'); ?>
        <input type="submit" value="ورود"/>
        <div style="text-align: left"><a style="
    font-size: 12px;
    color: #666;
" href="<?=Url::to(['site/policies'])?>">مطالعه قوانین سایت </a></div>
        <?php ActiveForm::end(); ?>
    </div>
    <div class="logRegBody" data-id="2">
        <?php $form = ActiveForm::begin(['id' => 'login-form', 'class' => 'form-account']); ?>
        <h5>خوش آمدید</h5>
        <h6>سلام، اینکه دوباره شما را اینجا میبینیم خوشحالیم</h6>
        <h6>لطفا برای استفاده از سایت ما ثبت نام کنید</h6>
        <?= Html::activeTextInput($SignupForm, 'username', ['class' => 'no-arrow', 'placeholder' => "شماره موبایل"]) ?>
        <input type="submit" value="ثبت نام"/>
        <?php ActiveForm::end(); ?>
    </div>
<?php
$JS = <<<KS
 $(".logRegBody").hide();
    $("#logTab li[data-id='1']").addClass("activeLog");
    $(".logRegBody[data-id='1']").show();
    $("#logTab li").click(function () {
    console.log($(this).data('id'))
        var id = $(this).data('id');
        $(".logRegBody").hide();
        $("#logTab li").removeClass("activeLog");
        $(this).addClass("activeLog");
        $(".logRegBody[data-id='" + id + "']").show();
    });
KS;
$this->registerJs($JS);

if (!empty($SignupForm->username)) {
    $js = '$("#logTab li[data-id=2]").trigger("click");';
} else {
    $js = '$("#logTab li[data-id=1]").trigger("click");';
}


$this->registerJs($js);