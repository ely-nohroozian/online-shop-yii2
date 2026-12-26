<?php
use yii\bootstrap4\ActiveForm;
?>
<div class="login-box">
    <div class="login-logo">
        <a href="../../index2.html"><b>ورود به سایت</b></a>
    </div>
    <!-- /.login-logo -->
    <?php
    if(!$verify){
    ?>
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">شماره همراه را وارد نمایید .</p>
                <?php
                $form = ActiveForm::begin();
                ?>
                <?=$form->field($model, 'username')->label('شماره همراه')?>
                <div class="row">
                    <!-- /.col -->
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block btn-flat">ورود</button>
                    </div>
                    <!-- /.col -->
                </div>
            <?php
            ActiveForm::end();
            ?>
        </div>
        <!-- /.login-card-body -->
    </div>
    <?php
    }else{
        ?>
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">کد تایید دریافتی را در زیر وارد نمایید</p>
                <?php
                                 $form = ActiveForm::begin();
                ?>
                <?=$form->field($model, 'username')->hiddenInput()->label(false)?>
                <?=$form->field($model, 'password')?>
                <div class="row">
                    <!-- /.col -->
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block btn-flat">ورود</button>
                    </div>
                    <!-- /.col -->
                </div>
                <?php
                ActiveForm::end();
                ?>
            </div>
            <!-- /.login-card-body -->
        </div>
        <?php
    }
    ?>
</div>
