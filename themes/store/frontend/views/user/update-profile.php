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
        <div class="editProfileImg">
            <img class="img-thumbnail rounded" src="<?=(empty($model->avatarImage)?"assets/img/65-658471_happy-man-happy-man-face-png.png":$model->avatarImage)?>">
            <img id="avatar-editor" src="assets/img/ImgDoorbin.png">
        </div>
        <div class="d-none">
            <?= $form->field($model, 'avatar')->fileInput(['id' => 'avatar'])->label(false) ?>
        </div>
        <h1>مشاهده و ویرایش اطلاعات حساب کاربری</h1>
        <h6>اطلاعات شما کاملا محرمانه هست و برای شخص دیگری نمایش داده نخواهد شد</h6>


            <?= Html::activeTextInput($model, 'name',[ 'placeholder' => 'نام'])?>
            <?= Html::activeTextInput($model, 'family',[ 'placeholder' => 'نام خانوادگی'])?>
            <?= Html::activeTextInput($model, 'email',[ 'placeholder' => 'ایمیل'])?>
            <?= Html::activeTextInput($model, 'mobile',[ 'placeholder' => 'شماره تلفن'])?>
            <input type="submit" value="ثبت و تکمیل اطلاعات">

    </div>
</div>
<?php
ActiveForm::end();
?>


<?php
$js =<<<JS
$('#avatar-editor').click(function(){
    $("#avatar").trigger('click')    
})
JS;
$this->registerJs($js);