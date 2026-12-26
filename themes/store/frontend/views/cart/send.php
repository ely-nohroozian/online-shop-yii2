<?php

use yii\bootstrap\ActiveForm;

$form = ActiveForm::begin()
?>
<div class="container">
    <div class="cart">
        <div class="cartContent">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3">
                        <?= $this->render('views/_steps', ['currentStep' => 3]) ?>
                    </div>
                    <div class="col-lg-9">
                        <div class="cartList">
                            <?= $this->render('views/_sendMethod') ?>

                            <div class="titlestyles2">
                                <div class="style3"></div><div class="style4"></div>
                                <h1>انتخاب زمان ارسال</h1>
                            </div>

                            <?= $this->render('views/_sendTime') ?>

                            <?=$this->render('views/_factor')?>

                            <?=$this->render('views/_mobileFactor')?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
ActiveForm::end();
?>