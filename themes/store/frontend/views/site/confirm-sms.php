<?php

/* @var $this \yii\web\View */

/* @var $content string */

use common\models\LoginForm;
use frontend\models\SignupForm;
use yii\helpers\Html;
use \themes\store\assets\StoreAsset;
use \kartik\form\ActiveForm;

$asset = StoreAsset::register($this);
$baseImagePath = $asset->baseUrl . '/assets/img';

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <base href="<?= $asset->baseUrl . '/' ?>">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>
<div class="code">
    <div class="CircleBG"></div>
    <div class="loginReg">
        <img src="assets/img/logo1.png"/>
        <a href="<?= Yii::$app->request->referrer ?>"><i class="fa fa-arrow-left"></i></a>
        <div class="logRegBody">
            <h5 class="phNumber"><?= substr($model->username, 7); ?> <?= substr($model->username, 4, 3); ?>
                <span> <?= substr($model->username, 0, 4); ?></span></h5>
            <a href="<?= \yii\helpers\Url::to(['login']) ?>"><h4>تغییر شماره موبایل</h4></a>
            <h6>کد 4 رقمی ثبت نام برای شما ارسال شد</h6>
            <h6>کد را در این قسمت وارد کنید</h6>
            <div class="sendAgain">
                <img src="assets/img/Group 22949.png"/>
                <a href="<?= \yii\helpers\Url::to(['confirm-sms', 'resend' => true]) ?>"><h6>ارسال مجدد کد</h6></a>
            </div>
            <?php
            $form = ActiveForm::begin([
                    'options' => [
                            'onsubmit' => 'onSubmit(event)'
                    ]
            ]);
            ?>
            <fieldset class='number-code'>
                <div>
                    <?php
                    $pass = rand(100000,999999);
                    ?>
                    <?= $form->field($model, 'username')->hiddenInput()->label(false); ?>
                    <?= $form->field($model, 'code')->hiddenInput(['id' => 'confirmed-code'])->label(false) ?>
                    <?= $form->field($model, 'password')->hiddenInput(['value' => $pass])->label(false) ?>
                    <?= $form->field($model, 're_password')->hiddenInput(['value' => $pass ])->label(false) ?>


                    <input name='code[]' class='code-input' required/>
                    <input name='code[]' class='code-input' required/>
                    <input name='code[]' class='code-input' required/>
                    <input name='code[]' class='code-input' required/>
                </div>
            </fieldset>
            <input type="submit" value="تایید کد"/>
            <?php
            ActiveForm::end();
            ?>
        </div>
    </div>
</div>

<script src="<?= $asset->baseUrl ?>/assets/js/jquery-3.6.0.min.js"></script>
<?php $this->endBody() ?>
</body>
</html>
<?= \coderius\hitCounter\widgets\hitCounter\HitCounterWidget::widget([]); ?>
<?php $this->endPage() ?>

<script>
    const inputElements = [...document.querySelectorAll('input.code-input')]

    inputElements.forEach((ele, index) => {
        ele.addEventListener('keydown', (e) => {
            if (e.keyCode === 8 && e.target.value === '') inputElements[Math.max(0, index - 1)].focus()
        })
        ele.addEventListener('input', (e) => {
            const [first, ...rest] = e.target.value
            e.target.value = first ?? ''
            if (index !== inputElements.length - 1 && first !== undefined) {
                inputElements[index + 1].focus()
                inputElements[index + 1].value = rest.join('')
                inputElements[index + 1].dispatchEvent(new Event('input'))
            }
        })
    })


    function onSubmit(e) {
        // e.preventDefault()
        const code = [...document.getElementsByClassName('code-input')]
            .filter(({name}) => name)
            .map(({value}) => value)
            .join('')
        $('#confirmed-code').val(code);

        return true;
    }
</script>
