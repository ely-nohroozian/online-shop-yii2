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


    <script src="<?= $asset->baseUrl ?>/assets/js/jquery-3.6.0.min.js"></script>

    <?php $this->endBody() ?>
    </body>
    </html>
    <script>
        $(document).ready(function () {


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