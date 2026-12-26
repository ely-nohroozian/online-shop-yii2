<?php

use themes\store\components\ActiveForm;
use common\models\property\ProductPropertyAssign;
use common\models\property\PropertyName;
use yii\widgets\Breadcrumbs;
use \frontend\widgets\RelatedProductWidget;
use \yii\helpers\Url;
use \yii\helpers\Html;
use common\settings\shop\Product as ProductSetting;
/**
 * @var $model \common\components\shop\ProductComponent
 */

$asset = \themes\store\assets\StoreAsset::register($this);
$baseImagePath = $asset->baseUrl . '/img';
$price = $model->getPrice();
$defaultPrice = $price[0];

?>
    <div class="container-fluid">
        <div class="main products">
            <?= Breadcrumbs::widget([
                'homeLink' => [
//                    'label' => '<i class="fa fa-home"></i><span>صفحه اصلی</span> ',
                    'label' => 'صفحه اصلی ',
                    'url' => Yii::$app->homeUrl,
                    'encode' => false// Requested feature
                ],

                'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
            ])
            ?>
        </div>
        <div class="mainContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="singlePost">
                        <div class="row">
                            <div class="col-lg-5 col-md-6 col-md-5 col-sm-12">
                                <?= $this->render('view/gallery', ['model' => $model]) ?>
                            </div>
                            <div class="col-lg-7 col-md-6 col-sm-12">
                                <div class="singlePostContent">
                                    <h5><?= $model->name ?></h5>
                                    <div class="postHeaderMeta">
                                        <div class="rates">
                                            <?php /*<img src="assets/img/Group 26157.png" />
                                            <img src="assets/img/Group 26157.png" />*/ ?>
                                            <img src="assets/img/1828961.png"/>
                                            <img src="assets/img/1828961.png"/>
                                            <img src="assets/img/1828961.png"/>
                                            <img src="assets/img/1828961.png"/><img src="assets/img/1828961.png"/>
                                            <span>5 از 5</span><?php /*<span>(امتیاز 30 نفر)</span> */ ?>
                                        </div>
                                        <div class="postMetaIcons">
                                            <i id="addFav" class="far fa-heart <?= ($isFav) ? 'active' : ''; ?>"></i>
                                            <i id="share" class="fas fa-share-alt"></i>
                                        </div>
                                    </div>
                                    <p>
                                        <?=$model->short_description?>
                                    </p>

                                    <div>
                                        <ul class="params-list">
                                            <li><span class="key">دسته بندی :</span><span>
                                                    <?php
                                                    $route = array_map(function ($cat){
                                                        if($cat != null){
                                                            return "<a href='".Url::to(['product/index' , 'category_id' => $cat->id])."'>".$cat->name."</a>";
                                                        }
                                                        return "";
                                                    }, $model->getCategoryRoute());
                                                    echo implode(", ", $route);
                                                    ?></span></li>
                                            <?php
                                            $topPropertyConfig = ProductSetting::getConfig('top_property', []);
                                            $topProperties = $model->getProperty($topPropertyConfig);
                                            foreach ($topProperties as $propertyName => $topProperty){
                                                $proeprtyMap = array_map(function ($property){
                                                    return "<a href='".Url::to([
                                                            'product/index' ,
                                                            'value_id' => $property['value_id'],
                                                            'property_id' => $property['proeprty_id'],
                                                        ])."'>".$property['value_text']."</a>";
                                                }, $topProperty);


                                                echo "<li><span class=\"key\">".$propertyName." :</span>";
                                                echo "<span>".implode(", ", $proeprtyMap)."</span>";
                                                echo "</li>";
                                            }

                                            ?>
                                        </ul>
                                    </div>

                                    <?php $form = ActiveForm::begin([
                                        'id' => 'add-cart',
                                        'action' => Url::to(['cart/add']),
                                        'method' => 'POST'
                                    ]); ?>
                                    <div class="postHeaderContent">
                                        <div class="quantity">
                                            <span>تعداد</span>
                                            <input name="count" type="number" min="1" max="999" step="1" value="1">
                                        </div>
                                        <div class="sPostPrice">
                                            <?php

                                            if ($defaultPrice['final_price'] != $defaultPrice['price']) {
                                                ?>
                                                <div class="srealprice">
                                                    <h5>قیمت اصلی: </h5>
                                                    <span><?= number_format($defaultPrice['price']) ?> تومان</span>
                                                </div>

                                                <div class="slastprice">
                                                    <h5>قیمت با تخفیف: </h5>
                                                    <span><?= number_format($defaultPrice['final_price']) ?> تومان</span>
                                                </div>
                                            <?php } else {
                                                ?>
                                                <div class="slastprice">
                                                    <h5>قیمت : </h5>
                                                    <span><?= number_format($defaultPrice['price']) ?> تومان</span>
                                                </div>
                                                <?php
                                            }
                                            ?>
                                        </div>
                                        <?php
                                        if((int) $defaultPrice['stock'] > 0){
                                            ?>
                                            <button type="submit" class="btn addtobasket">
                                                <img src="assets/img/Group 26165.png"/>افزودن به سبد خرید
                                            </button>
                                            <?php
                                        }else{
                                            ?>
                                            <a type="submit" class="btn alertme">
                                                <i class="fas fa-bell"></i>
                                                زمان موجودی ، خبرم کن
                                            </a>

                                            <?php
                                        }?>

                                    </div>
                                    <?php
                                    echo Html::hiddenInput('product_id', $model->id);

                                    ActiveForm::end();
                                    ?>
                                    <?php
                                    if($model->isChargable())
                                    {
                                    ?>
                                    <div>
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="alert-warning" style="margin-top: 10px; border-radius: 5px; padding: 10px;">
                                                    <i class="fas fa-star"></i>
                                                    به ازای خرید این محصول کیف پول خود را <?=number_format($model->getChargePrice())?>  تومان شارژ کنید
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                    }
                                    ?>
                                </div>

                                <div class="sAdv">
                                    <div class="row">
                                        <div class="col-lg-3 col-md-6 col-sm-6">
                                            <div class="ouradv">
                                                <img src="assets/img/pay-to-loc.png"/>
                                                <div>
                                                    <h5>ارسال به سراسر کشور</h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6">
                                            <div class="ouradv">
                                                <img src="assets/img/revers-guranty.png"/>
                                                <div>
                                                    <h5>ضمانت بازگشت کالا</h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6">
                                            <div class="ouradv">
                                                <img src="assets/img/pulump-guranty.png"/>
                                                <div>
                                                    <h5>پرداخت امن</h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6">
                                            <div class="ouradv">
                                                <img src="assets/img/3888498.png"/>
                                                <div>
                                                    <h5>پشتیبانی 24/7</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="sPostMeta">
                        <div class="sPostMetaHeader">
                            <ul id="metaTabs">
                                <li class="activeSel" data-id="1">توضیحات محصول</li>
                                <li data-id="2">اطلاعات محصول</li>
                                <?php
                                $comments = $model->comments;
                                ?>
                                <li data-id="3">نظرات <span>(<?= (!empty($comments))?count($comments):"0"; ?>)</span></li>
                                <li data-id="4">پرسش و پاسخ</li>
                            </ul>
                        </div>
                        <div class="sPostMetaBody">
                            <?= $this->render('view/description', ['model' => $model]); ?>
                            <?= $this->render('view/property', ['model' => $model]) ?>
                            <?= $this->render('view/comment', ['model' => $model]) ?>
                            <?= $this->render('view/question', ['model' => $model]) ?>

                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="sections">
                        <h1 class="sectionTitle">محصولات پیشنهادی</h1>
                        <span style="width: 20px; height: 20px;border: 5px solid #049566; border-radius: 100%;display: block; margin: 0 auto;margin-bottom: 40px;margin-top: -20px;"></span>
                        <div class="row">
                            <?php
                            $related = new \common\components\shop\RelatedProduct($model->id);
                            $relatedProducts = $related->byCategory();
                            foreach ($relatedProducts as $relatedProduct){
                                ?>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                                    <div class="recentView">
                                        <?php
                                            $relatedPR = new \common\components\shop\ProductComponent($relatedProduct);
                                            $price = current($relatedPR->getPrice());

                                        ?>
                                        <?php
                                        if(!empty($price['off_percent'])){
                                        ?>
                                            <div class="offer"><?=$price['off_percent']?>% تخفیف</div>
                                            <?php
                                        }
                                            ?>
                                        <div class="recentImg">
                                            <img src="<?=$relatedPR->getImage()?>"/>
                                            <div class="recentMeta">
                                                <a href="<?=Url::to(['product/view', 'id' => $relatedPR->id])?>"><span><img src="assets/img/Group 26165.png"/>افزودن به سبد خرید</span></a>
                                                <i class="far fa-heart"></i>
                                            </div>
                                        </div>
                                        <h5><a href="<?=Url::to(['product/view', 'id' => $relatedPR->id])?>"><?=$relatedPR->name?></a></h5>
                                        <?php
                                        /*
                                         <div class="rates">
                                            <img src="assets/img/Group 26157.png"/><img
                                                    src="assets/img/Group 26157.png"/><img
                                                    src="assets/img/1828961.png"/><img src="assets/img/1828961.png"/><img
                                                    src="assets/img/1828961.png"/>
                                        </div>
                                         */
                                        ?>

                                    <?php
                                    if(!empty($price['off_percent'])){
                                    ?>
                                        <span class="offPrice" style="display: block"><?=number_format($price['final_price'])?> تومان</span>
                                        <span class="lastprice"><?=number_format($price['price'])?> تومان</span>
                                        <?php
                                    }else{
                                        ?>
                                        <span style="display: block"><?=number_format($price['price'])?></span>
                                        <?php
                                    }
                                        ?>
                                    </div>
                                </div>
                                <?php
                            }
                            ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


<?php
//auth form
$backetControllerUrl = \yii\helpers\Url::to(['cart/basket-widget']);
$addToCartJs = <<< JS

$('#add-cart').on('beforeSubmit', function(e) {
    var form = $(this);
    var formData = form.serialize();
    
    $.ajax({
        url: form.attr("action"),
        type: form.attr("method"),
        data: formData,
        success: function (data) {
            var _icon = 'success';
            var _text = 'با موفقیت به سبد اضافه شد';
            if(data.status != true){
                var _icon = 'warning';
                var _text = 'خطا در ثبت اطلاعات';             
            }else{
                $.get('$backetControllerUrl', function(_html){
                    $('.basketcount').replaceWith(_html);
                })
                
            }
            swal({
                icon: _icon,
                text: _text,
                buttons:false,
                // showConfirmButton: false,
                timer: 3000
            });
        }
    });
}).on('submit', function(e){
    e.preventDefault();
});
JS;

$this->registerJs($addToCartJs);


$bookmarkLink = \yii\helpers\Url::to(['product/toggle-bookmark', 'product_id' => $model->id]);
$alertMe = Url::to(['product/alert-me', 'product_id' => $model->id]);
$jsNew = <<<JS
$("#openMenu").click(function () {
                $(".mobileHeaderList").fadeIn(300);
            });
            $("#closeMenu").click(function () {
                $(".mobileHeaderList").fadeOut(300);
            });

            $(".toggleDpDown").click(function () {
                if ($(".toggleDpDown span").attr("class") == "fa fa-chevron-down") {
                    var id = $(this).data('id');
                    $(".toggleDpDown span").attr("class", "fa fa-chevron-up");
                    $(".mobileHeaderList ul li ul[data-id='" + id + "']").show(300);
                }
                else {
                    var id = $(this).data('id');
                    $(".toggleDpDown span").attr("class", "fa fa-chevron-down");
                    $(".mobileHeaderList ul li ul[data-id='" + id + "']").hide(300);
                }
            });

            $('#addFav').click(function(){
                $.get('$bookmarkLink',{product_id:{$model->id} , active : $(this).hasClass('active')?0:1 })
                $(this).toggleClass('active');
                
            })
          
            tippy('#addFav', {
                content: 'افزودن به علاقه مندی',
            });
            tippy('#share', {
                content: 'اشتراک گذاری',
            });


            function QATab() {



               
                $(".haveAnswerHeader i").click(function () {
                    $(this).parents(".haveAnswer:first").find('.commentsSection').toggle();
                    $(this).toggleClass("fa-chevron-up");
                    $(this).toggleClass("fa-chevron-down");
                    // if ($(this).attr("class") == ("fa fa-chevron-down")) {
                    //     var id = $(this).data('id');
                    //     $(this).attr("class", "fa fa-chevron-up")
                    //     $(".commentsSection .commentsSection[data-id='" + id + "']").show(500);
                    // }
                    // else {
                    //     var id = $(this).data('id');
                    //     $(this).attr("class", "fa fa-chevron-down");
                    //     $(".commentsSection .commentsSection[data-id='" + id + "']").hide(500);
                    // }
                })

            }
            QATab();

        });

        jQuery('<div class="quantity-nav"><div class="quantity-button quantity-up">+</div><div class="quantity-button quantity-down">-</div></div>').insertAfter('.quantity input');
        jQuery('.quantity').each(function () {
            var spinner = jQuery(this),
              input = spinner.find('input[type="number"]'),
              btnUp = spinner.find('.quantity-up'),
              btnDown = spinner.find('.quantity-down'),
              min = input.attr('min'),
              max = input.attr('max');

            btnUp.click(function () {
                var oldValue = parseFloat(input.val());
                if (oldValue >= max) {
                    var newVal = oldValue;
                } else {
                    var newVal = oldValue + 1;
                }
                spinner.find("input").val(newVal);
                spinner.find("input").trigger("change");
            });

            btnDown.click(function () {
                var oldValue = parseFloat(input.val());
                if (oldValue <= min) {
                    var newVal = oldValue;
                } else {
                    var newVal = oldValue - 1;
                }
                spinner.find("input").val(newVal);
                spinner.find("input").trigger("change");
            });

            function MetaTabs() {
                $(".metaTab").hide();
                $("#metaTabs li[data-id='1']").addClass("activeSel");
                $(".metaTab[data-id='1']").show(0);

                $("#metaTabs li").click(function () {
                    var id = $(this).data('id');

                    $(".metaTab").hide(0);
                    $("#metaTabs li").removeClass("activeSel");
                    $(this).addClass("activeSel");
                    $(".metaTab[data-id='" + id + "']").show(0);
                })
            }
            MetaTabs();
            
            
            $(".alertme").click(function(){
                $.getJSON('$alertMe', {}, function(_return){
                    
                    console.log(_return.status)
                    if(_return.status == false){
                        swal({
                            icon: 'warning',
                            text: _return.message,
                            buttons:false,
                            // showConfirmButton: false,
                            timer: 3000
                        });
                    }
                });
            })
JS;
$this->registerJs($jsNew);