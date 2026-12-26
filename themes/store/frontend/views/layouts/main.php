<?php

/* @var $this \yii\web\View */

/* @var $content string */


use yii\helpers\Html;
use \themes\store\assets\StoreAsset;
use \yii\helpers\Url;
use \common\components\shop\BascketComponent;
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
    <link rel="icon" type="image/png" href="assets/img/favicon.png" />
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<div class="header">
    <div class="container">
        <div class="headerTop">
            <div class="headerRight">
                <img src="assets/img/logo1.png"/>
                <form action="<?=Url::to(['product/index'])?>">
                <div class="search">
                    <input type="text" name="ProductSearch[name]" placeholder="دنبال چی هستی؟..."/>
                    <i style="cursor: pointer" id="head_search_btn" class="fa fa-search"></i>
                </div>
                </form>
            </div>
            <div class="headerLeft">
                <div class="headericons">
<!--                    <div>-->
<!--                        <img src="assets/img/heart-2036065.png"/>-->
<!--                    </div>-->
<!--                    <div class="bordersep"></div>-->
                    <div>
                        <span class="basketcount">
                            <?php
                            $carts = BascketComponent::showBascket();
                            if(!empty($carts)){
                                echo "<span class=\"iconMeta\">".count($carts)."</span>";
                            }
                            ?>
                        </span>
                        <a href="<?=Url::to(['cart/show'])?>"><img src="assets/img/bag.png"/></a>
                    </div>
                </div>
                <div class="regLog">
                    <?php
                    if (!Yii::$app->user->isGuest) {
                        ?>
                        <a href="<?= Url::to(['user/index']) ?>"><i class="fa fa-user"></i>ورود به پنل</a>
                        <?php
                    } else {
                        ?>
                        <a href="<?= Url::to(['site/login']) ?>"><i class="fa fa-user"></i>ورود | عضویت</a>
                        <?php
                    }
                    ?>

                </div>
            </div>
        </div>
        <div class="headerBot">
            <div class="headerRight">
                <?=$this->render('menu')?>
            </div>
            <div class="headerLeft">
                <a href="<?=Url::to(['product/request'])?>">
                    درخواست محصول
                    <img src="assets/img/XMLID_15_.png"/>
                </a>
            </div>
        </div>
    </div>
</div>
<div class="mobileHeader">
    <i id="openMenu" class="fa fa-bars"></i>
    <div class="search">
        <input type="text" name="search" placeholder="دنبال چی هستی؟..."/>
        <i class="fa fa-search"></i>
    </div>
    <div class="rmMenu">
        <div class="rmMnuCart">
            <span class="basketcount">
                 <?php
                 $carts = BascketComponent::showBascket();
                 if(!empty($carts)){
                     echo "<span class=\"iconMeta\">".count($carts)."</span>";
                 }
                 ?>
            </span>
            <a href="<?=Url::to(['cart/show'])?>"><img src="assets/img/bag.png"/></a>
        </div>
        <i class="fa fa-user"></i>
    </div>
</div>

<?=$this->render('mobile-menu');?>


<?php if (Yii::$app->session->hasFlash('error')): ?>

    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible" role="alert">
            <strong> خطا !</strong>
            <?php echo (Yii::$app->session->getFlash('error'));?>

        </div>
    </div>

<?php endif; ?>

<?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible " role="alert">
            <?php echo (Yii::$app->session->getFlash('success'));?>

        </div>
    </div>

<?php endif; ?>

<?= $content ?>

<div class="footer">
    <div class="container">
        <div class="conFooter">
            <img src="assets/img/Group 26155.png"/>
            <div class="footerMain">
                <div class="footerMainTop">
                    <ul>
<!--                        <li><a href="/"><i class="fa fa-long-arrow-alt-left"></i>صفحه اصلی</a></li>-->
<!--                        <li><a href="/product/"><i class="fa fa-long-arrow-alt-left"></i>محصولات ما</a></li>-->
                        <li><a href="<?=Url::to(['site/aboutus'])?>"><i class="fa fa-long-arrow-alt-left"></i>درباره ما</a></li>
                        <li><a href="<?=Url::to(['site/contactus'])?>"><i class="fa fa-long-arrow-alt-left"></i>تماس با ما</a></li>
                        <li><a href="<?=Url::to(['site/policies'])?>"><i class="fa fa-long-arrow-alt-left"></i>قوانین سایت</a></li>
                        <li><a href="<?=Url::to(['site/complaint'])?>"><i class="fa fa-long-arrow-alt-left"></i>ثبت شکایات</a></li>
                    </ul>
                    <ul class="social">
<!--                        <li><a href="#"><i style="color:#2BA3D6;" class="fab fa-telegram-plane"></i></a></li>-->
                        <li><a target="_blank" href="https://www.instagram.com/example.com_official/"><i style="color:#9E32AE;" class="fab fa-instagram"></i></a></li>
<!--                        <li><a href="#"><i style="color:#02258B;" class="fab fa-facebook-square"></i></a></li>-->
<!--                        <li><a href="#"><i style="color:#1C99E6;" class="fab fa-twitter"></i></a></li>-->

                    </ul>
                </div>
                <div class="footerMainBottom">
                    <i class="fa fa-long-arrow-alt-left"></i>
                    <p>استفاده از مطالب سایت ما فقط برای مقاصد غیر تجاری و با ذکر منبع بلامانع است</p>
                </div>
            </div>
            <div class="Namad" >
                <div class="namadItem">
                    <img src="assets/img/samandehi.png" style="display: none"/>
                </div>
                <div class="namadItem">
                    
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= $asset->baseUrl ?>/assets/js/jquery-3.6.0.min.js"></script>

<?php $this->endBody() ?>
</body>
</html>
<script>
    $(document).ready(function () {

        $("#head_search_btn").click(function (){
            $(this).parents('form:first').submit();
        })

        // $("#offProductSlider").owlCarousel({
        //     nav: true,
        //     dots: false,
        //     rtl: true,
        //     responsive: {
        //         0: {
        //             items: 1,
        //             nav: false,
        //             dots: true,
        //         },
        //         500: {
        //             items: 2,
        //             nav: false,
        //             dots: true,
        //         },
        //         900: {
        //             items: 3
        //         },
        //         1000: {
        //             items: 4
        //         }
        //     }
        // });
        $("#commentsSlider").owlCarousel({
            dots: true,
            rtl: true,
            responsive: {
                0: {
                    items: 1,
                    nav: false,
                    dots: true,
                },

                1000: {
                    items: 3
                }
            }
        });
    });


    $("#openMenu").click(function () {
        $(".mobileHeaderList").fadeIn();
    });
    $("#closeMenu").click(function () {
        $(".mobileHeaderList").fadeOut();
    });

    $(".toggleDpDown").click(function () {
        if ($(".toggleDpDown span").attr("class") == "fa fa-chevron-down") {
            var id = $(this).data('id');
            $(".toggleDpDown span").attr("class", "fa fa-chevron-up");
            $(".mobileHeaderList ul li ul[data-id='" + id + "']").show();
        } else {
            var id = $(this).data('id');
            $(".toggleDpDown span").attr("class", "fa fa-chevron-down");
            $(".mobileHeaderList ul li ul[data-id='" + id + "']").hide();
        }
    });

</script>
<?php $this->endPage() ?>