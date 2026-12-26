<?php
use \common\components\FileManager as ImageComponent;
use practically\chartjs\Chart;

/**
 * @var $model \common\models\product\Product
 */
$gallery = $model->getGallery();

?>
    <div class="postImageSlider">
        <?php
        if(!empty($defaultPrice['off_percent'])){
            echo '<span class="offer">'.$defaultPrice['off_percent'].'% تخفیف</span>';

        }
        ?>
        <ul id="postImageSlider">

            <?php
            foreach ($gallery as $pic){
                ?>
                <li data-thumb="<?=$pic?>" data-src="<?=$pic?>">
                    <img src="<?=$pic?>" />
                </li>

                <?php
            }
            ?>

        </ul>
    </div>
<?php
$js =<<<KS
$('#postImageSlider').lightSlider({
                gallery: true,
                item: 1,
                loop: true,
                thumbItem: 9,
                slideMargin: 0,
                enableDrag: false,
                currentPagerPosition: 'left',
                onSliderLoad: function (el) {
                    el.lightGallery({
                        selector: '#postImageSlider .lslide'
                    });
                }
            });
KS;
$this->registerCssFile('assets/css/lightslider.min.css');
$this->registerCssFile('assets/css/lightgalery.css');
$this->registerJsFile('assets/js/lightgalery.min.js');
$this->registerJsFile('assets/js/lightslider.min.js');
$this->registerJsFile('https://unpkg.com/@popperjs/core@2/dist/umd/popper.min.js');
$this->registerJsFile('https://unpkg.com/tippy.js@6/dist/tippy-bundle.umd.js');
$this->registerJs($js);

?>

<?php
/*
<div class="product-gallery default">
    <img class="zoom-img" id="img-product-zoom"
         src="<?= $defaultImage ?>"
         data-zoom-image="<?= $defaultImage?>" width="411"/>

    <div id="gallery_01f" style="width:500px;float:left;">
        <ul class="gallery-items">
            <?php
            foreach ($gallery as $gImage){
                ?>
                <li>
                    <a href="#" class="elevatezoom-gallery active" data-update=""
                       data-image="<?= $gImage ?>"
                       data-zoom-image="<?= $gImage ?>">
                        <img src="<?= $gImage ?>"
                             width="100"/></a>
                </li>
                <?php
            }
            ?>

        </ul>
    </div>
</div>



<ul class="gallery-options">
    <li>
        <button class="add-favorites <?= ($isFav) ? 'favorites' : ''?>" data-id="<?= $model->id ?>"><i class="fa fa-heart"></i></button>
        <span class="tooltip-option">افزودن به علاقمندی</span>
    </li>
    <li>
        <button data-toggle="modal" data-target="#myModal"><i
                    class="fa fa-share-alt"></i>
        </button>
        <span class="tooltip-option">اشتراک گذاری</span>
    </li>
    <li>
        <button data-toggle="modal" data-target="#priceModal"><i
                    class="fa fa-area-chart"></i>
        </button>
        <span class="tooltip-option">تغییرات قیمت</span>
    </li>
</ul>
<!-- Modal Core -->
<div class="modal-share modal fade" id="myModal" tabindex="-1" role="dialog"
     aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">
                    &times;
                </button>
                <h4 class="modal-title" id="myModalLabel">اشتراک گذاری</h4>
            </div>
            <div class="modal-body">
                <form class="form-share">
                    <div class="form-share-title">اشتراک گذاری در شبکه های اجتماعی</div>
                    <div class="row">
                        <div class="col-12">
                            <ul class="btn-group-share">
                                <li><a href="#" class="btn-share btn-share-twitter"
                                       target="_blank"><i class="fa fa-twitter"></i></a>
                                </li>
                                <li><a href="#" class="btn-share btn-share-facebook"
                                       target="_blank"><i
                                                class="fa fa-facebook"></i></a>
                                </li>
                                <li><a href="#" class="btn-share btn-share-google-plus"
                                       target="_blank"><i class="fa fa-google-plus"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="form-share-title">ارسال به ایمیل</div>
                    <div class="row">
                        <div class="col-12">
                            <label class="ui-input ui-input-send-to-email">
                                <input class="ui-input-field" type="email"
                                       placeholder="آدرس ایمیل را وارد نمایید.">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <button class="btn-primary">ارسال</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <form class="form-share-url default">
                    <div class="form-share-url-title">آدرس صفحه</div>
                    <div class="row">
                        <div class="col-12">
                            <label class="ui-url">
                                <input class="ui-url-field"
                                       value="https://www.example.com">
                            </label>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal Core -->
<!-- Modal Core -->
<div class="modal-share modal fade" id="priceModal" tabindex="-1" role="dialog"
     aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"
                        aria-hidden="true">
                    &times;
                </button>
                <h4 class="modal-title" id="myModalLabel">تغییرات قیمت</h4>
            </div>
            <div class="modal-body">
                <?php
                $price = \common\models\product\ProductPriceHistory::find()->andWhere(['product_id' => $model->id])->orderBy('created_at asc')->all();
                $priceList = $timeList = [];
                foreach ($price as $p){
                    $priceList[] = ($p->price);
                    $timeList[] = Yii::$app->jdate->date("Y/m/d", $p->created_at);

                }
                echo "1";
                echo Chart::widget([
                    'type' => Chart::TYPE_LINE,
                    'labels' => $timeList,

                    'datasets' => [
                        [
                            'label' => "قیمت",
                            'data' => $priceList
                        ]
                    ]
                ]);
                ?>
            </div>
            <div class="modal-footer">

            </div>
        </div>
    </div>
</div>
<!-- Modal Core -->

<?php

$favUrl = \yii\helpers\Url::to(['user/favorite']);
$jsFav = <<< JS
$("body").on("click" , ".add-favorites" , function(){
   var _productId = $(this).data('id');
    $.ajax({
        url: '$favUrl',
        type: 'POST',
        data: {
            _productId : _productId , 
        },
        success: function (data) {
            
            
        },
        
    });
});

JS;
$this->registerJs($jsFav);
*/
?>
