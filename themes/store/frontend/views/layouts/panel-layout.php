<?php

/* @var $this \yii\web\View */

/* @var $content string */

use common\components\Wallet;
use yii\helpers\Html;
use \themes\store\assets\StorePanelAsset;
use \yii\helpers\Url;
$asset = StorePanelAsset::register($this);
$baseImagePath = $asset->baseUrl.'/assets/img';

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <base href="<?=$asset->baseUrl.'/'?>">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-3 col-md-3 col-sm-12 sidebar">
            <div class="sidebarContent">
                <div class="sidebarHeader" style="position: relative">
                    <a href="<?=Url::to(['wallet/index'])?>">
                    <div style="position:absolute;bottom: 1px;left: 10px;font-size: 11px;">
                        اعتبار کیف پول :
                        <?= number_format((new Wallet(Yii::$app->user->getId()))->getCredit()); ?>
                        ریال
                    </div>
                    </a>
                    <i class="fa fa-times"></i>
                    <?php
                    $avatar = Yii::$app->user->identity->avatarImage ?? "assets/img/65-658471_happy-man-happy-man-face-png.png";

                    ?>
                    <img class="avatar img-thumbnail rounded-3" src="<?=$avatar?>">


                </div>
                <div class="sidebarBody">

                    <div class="row">
                        <div class="input-group mb-3" style="position: relative">
                            <button style="position: absolute; top: 16px; right:15px; border : 0px" class="btn-outline-secondary" type="button"><i class="fas fa-copy"></i></button>
                            <input id="foo" class="input-field" style="text-align: left" value="<?=Url::to(['user/friend', 'id' => Yii::$app->user->id],true)?>">
                        </div>
                    </div>

                    <ul>
                        <li><a href="<?=Url::to(['site/index'])?>"><img src="assets/img/011-house.png" />وب سایت<i class="fa fa-chevron-left"></i></a></li>
                        <li><a href="<?=Url::to(['user/index'])?>"><img src="assets/img/category-2036073.png" />داشبورد<i class="fa fa-chevron-left"></i></a></li>
                        <li><a href="<?=Url::to(['factor/index'])?>"><img src="assets/img/bag-2036076.png" /> سفارشات من<i class="fa fa-chevron-left"></i></a></li>
                        <li><a href="<?=Url::to(['address/index'])?>"><img src="assets/img/location-2036063.png" />آدرس های من<i class="fa fa-chevron-left"></i></a></li>
                        <li><a href="<?=Url::to(['user/fav-list'])?>"><img src="assets/img/heart-2036065.png" />علاقه مندی ها<i class="fa fa-chevron-left"></i></a></li>
                        <li><a href="<?=Url::to(['user/update-profile'])?>"><img src="assets/img/profile-2036059.png" />اطلاعات حساب کاربری<i class="fa fa-chevron-left"></i></a></li>
                        <li><a href="<?=Url::to(['user/logout'])?>"><img src="assets/img/17547.png" />خروج<i class="fa fa-chevron-left"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-9 col-md-9 col-sm-12 panel">
            <div class="col-12 mobileSide">
                <a href="<?=Url::to(['/']);?>"><img src="assets/img/3884324.png" /></a>
                <img id="openMenu" src="assets/img/category-2036073.png" />
            </div>
            <div class="panelHeader">
                <div class="panelHeaderR">
                    <img src="assets/img/3884324.png" />
                    <h5>پنل کاربری</h5>
                </div>
                <div class="panelHeaderL">
                                    <?php /*
                    <h5 class="mx-2 "> سلام <?=Yii::$app->user->identity->name?> </h5>
                    <img src="<?=$avatar?>" class="avatar " />
                    */ ?>
                </div>
            </div>
            <?=$content?>
        </div>
    </div>
</div>


<script src="<?=$asset->baseUrl?>/assets/js/jquery-3.6.0.min.js"></script>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
<script>
    $("#openMenu").click(function () {
        $(".sidebar").addClass("sidebarActive");
    });
    $(".sidebarHeader i").click(function () {
        $(".sidebar").removeClass("sidebarActive");
    });

    $( document ).ready(function() {

        new ClipboardJS('.btn');

    });
</script>
<?php

$this->registerJsFile('https://unpkg.com/clipboard@2/dist/clipboard.min.js');