<?php

use common\components\shop\BascketComponent;
use common\components\shop\DiscountComponent;
use \yii\bootstrap\ActiveForm;
use yii\helpers\Url;


?>
<?php
$form = ActiveForm::begin()
?>

<div class="container">
    <div class="cart">
        <div class="cartContent">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3">
                        <?= $this->render('views/_steps', ['currentStep' => 2]) ?>
                    </div>
                    <div class="col-lg-9">
                        <div class="cartList">
                            <div class="addressTab">
                                <ul>
                                    <li class="activeAdd"><a href="<?=Url::to(['address/index'])?>">مدیریت آدرس های من</a></li>
                                    <li><a href="<?=Url::to(['address/create', 'refer' => urlencode(Url::current())])?>">اضافه کردن آدرس جدید</a></li>
                                </ul>
                            </div>

                            <?= $this->render('views/_address_items', ['addresses' => $addresses]) ?>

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
$form::end();
?>
