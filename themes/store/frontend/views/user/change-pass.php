<?php

use themes\store\components\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

?>


<?php $form = ActiveForm::begin([
        'class' => 'form-account',
    ]
);
?>
<div class="editProfileForm">
    <div class="editProfile">

        <h1>تغییر رمز کاربری</h1>
        <h6>جهت تغییر کلمه عبور خود ؛ ابتدا کلمه عبور فعلی را وارد نمایید </h6>

        <?php
        if (!empty($msg)) { ?>
            <div class="alert alert-danger">
                <?php
                foreach ($msg as $m) {
                    echo'<li>'. $m[0] . '</li>' ;
                } ?>
            </div>
            <?php
        }
        ?>
        <?= Html::activeTextInput($model, 'oldPass',[ 'placeholder' => 'رمز فعلی'])?>
        <?= Html::activeTextInput($model, 'newPass',[ 'placeholder' => 'رمز عبور جدید'])?>
        <?= Html::activeTextInput($model, 're_password',[ 'placeholder' => 'تکرار رمز عبور جدید'])?>
        <input type="submit" value="تغییر کلمه عبور">

    </div>
</div>
<?php
ActiveForm::end();
?>

