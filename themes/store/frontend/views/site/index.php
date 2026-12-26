<?php

use common\models\general\Banner;
use frontend\widgets\ProductByCategoryWidget;
use \frontend\widgets\SliderWidget;
use \frontend\widgets\BestSellerWidget;
use \frontend\widgets\MostVisitWidget;
use \frontend\widgets\NewestWidget;
use \themes\store\assets\StoreAsset;
use \frontend\widgets\BannerWidget;
use \frontend\widgets\onSaleWidget;
use \common\settings\shop\Category as CategorySetting;
use \common\models\Category;
use yii\helpers\Url;

$asset = StoreAsset::register($this);
$baseImagePath = $asset->baseUrl . '/assets/img';
?>

    <div class="container-fluid">
        <div class="main">
            <div class="row">
                <div class="col-md-8">
                    <?= SliderWidget::widget() ?>
                </div>
                <div class="col-md-4 banner-slider">
                    <?= BannerWidget::widget(['position' => Banner::POSITION_SITE_HOME_SLIDER_SIDE, 'layout' => 'v']) ?>
                </div>
            </div>

            <style>
                .bgsection {
                    border-radius: 10px !important;
                }

                .bgsection img {
                    height: 40px;
                }

                .bgsection h5 {
                    font-size: 14px;
                }

                .bgsection h6 {
                    font-size: 13px;
                }

                .ouradv {
                    margin-bottom: 0px !important;
                }
            </style>
            <div class="sections bgsection" style="
    padding: 18px;
    text-align: center;
    margin: auto;
">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="ouradv justify-content-center">
                            <img class="mb-auto" src="<?= $baseImagePath ?>/pay-to-loc.png"/>
                            <div>
                                <h5>ارسال به سراسر کشور</h5>
                                <h6>ارسال با دسته بندی</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="ouradv justify-content-center">
                            <img class="mb-auto" src="<?= $baseImagePath ?>/revers-guranty.png"/>
                            <div>
                                <h5>ضمانت بازگشت کالا</h5>
                                <h6>در صورت مشکل در کالا</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="ouradv justify-content-center">
                            <img class="mb-auto" src="<?= $baseImagePath ?>/pulump-guranty.png"/>
                            <div>
                                <h5>پرداخت امن</h5>
                                <h6>پرداخت 100% مطمئن</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="ouradv justify-content-center">
                            <img class="mb-auto" src="<?= $baseImagePath ?>/3888498.png"/>
                            <div>
                                <h5>پشتیبانی 24/7</h5>
                                <h6>پشتیبانی اختصاصی</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<style>
    .adv-banner img{
        width: 100%;
        height: auto;
        border-radius: 10px;
    }
</style>
            <div class="row sections adv-banner">
                <?= BannerWidget::widget(['position' => Banner::POSITION_SITE_HOME_UNSERSLIDER]) ?>
            </div>

        </div>
    </div>
    <div class="container">
        <div class="sections">
            <h1 class="sectionTitle">محصولات فروشگاه ما در یک نگاه</h1>
            <div class="row">
                <?php
                $categorySetting = (int)CategorySetting::getConfig('special_category');
                $categories = Category::find()->andWhere(['parent_id' => $categorySetting])->limit(6)->all();
                foreach ($categories as $category) {
                    ?>
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="productCats">
                            <div class="productCatImg">
                                <img src="<?= $category->getIconUrl(null, 112) ?>"/>
                            </div>
                            <h5>
                                <a href="<?= Url::to(['product/index', 'ProductSearch' => ['category_id' => $category->id]]) ?>"><?= $category->name ?></a>
                            </h5>
                        </div>
                    </div>
                    <?php
                }
                ?>

            </div>
        </div>
    </div>
    <div style="position:relative;">
        <div class="productbg"></div>
        <div class="container-fluid">
            <div class="main">
                <div class="sections">
                    <h1 class="sectionTitle">جدیدترین محصولات فروشگاه</h1>
                    <span class="cricle-menu"></span>
                    <?= NewestWidget::widget() ?>
                </div>
            </div>

        </div>
    </div>
    <div class="container">
        <div>
            <div class="row ">
                <?= BannerWidget::widget(['position' => Banner::POSITION_SITE_HOME_AFTER_NEW]); ?>
            </div>

        </div>
    </div>

    <div class="sections imgbg">
        <div class="container">
            <div class="sectionTitle2">
                <div class="titlestyle">
                    <span class="style2"></span> <span class="style1"> </span>
                    <h5>محصولات با تخفیف</h5>
                </div>
                <a href="<?=Url::to(['product/index', 'ProductSearch' => ['onsale' => 1]])?>">مشاهده همه <img src="<?= $baseImagePath ?>/Group 26163.png"/></a>
            </div>
            <?= onSaleWidget::widget([
                'moreUrl' => Url::to(['product/index', 'ProductSearch' => ['onsale' => 1]])
            ]) ?>
        </div>
    </div>
    <div class="container">
        <div class="main">
            <div class="row sections">
                <?= BannerWidget::widget(['position' => Banner::POSITION_SITE_HOME_AFTER_ONSALE]); ?>
            </div>
            <?php
            /*
            <div class="sections">
                <h1 class="sectionTitle">نظرات مشتریان ما در یک نگاه</h1>
                <h2 class="sectionsubTitle">مشتریان ما در مورد محصولات ما چه گفته اند و نظرشون در مورد ما چی هست</h2>
                <div id="commentsSlider" class="owl-carousel owl-theme">
                    <div class="item">
                        <div class="comment">
                            <div class="commentHeader">
                                <img src="<?= $baseImagePath ?>/avatar.png" />
                                <div class="commentMeta">
                                    <h5>صمد سپهری</h5>
                                    <h6>نوع سفارش مشتری</h6>
                                </div>
                                <img src="<?= $baseImagePath ?>/3003955.png" />
                            </div>
                            <div class="commentBody">
                                <p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است. چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز و کاربردهای متنوع با هدف بهبود ابزارهای کاربردی می باشد. </p>
                                <div class="rates">
                                    <img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="comment">
                            <div class="commentHeader">
                                <img src="<?= $baseImagePath ?>/avatar.png" />
                                <div class="commentMeta">
                                    <h5>صمد سپهری</h5>
                                    <h6>نوع سفارش مشتری</h6>
                                </div>
                                <img src="<?= $baseImagePath ?>/3003955.png" />
                            </div>
                            <div class="commentBody">
                                <p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است. چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز و کاربردهای متنوع با هدف بهبود ابزارهای کاربردی می باشد. </p>
                                <div class="rates">
                                    <img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="comment">
                            <div class="commentHeader">
                                <img src="<?= $baseImagePath ?>/avatar.png" />
                                <div class="commentMeta">
                                    <h5>صمد سپهری</h5>
                                    <h6>نوع سفارش مشتری</h6>
                                </div>
                                <img src="<?= $baseImagePath ?>/3003955.png" />
                            </div>
                            <div class="commentBody">
                                <p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است. چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز و کاربردهای متنوع با هدف بهبود ابزارهای کاربردی می باشد. </p>
                                <div class="rates">
                                    <img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="comment">
                            <div class="commentHeader">
                                <img src="<?= $baseImagePath ?>/avatar.png" />
                                <div class="commentMeta">
                                    <h5>صمد سپهری</h5>
                                    <h6>نوع سفارش مشتری</h6>
                                </div>
                                <img src="<?= $baseImagePath ?>/3003955.png" />
                            </div>
                            <div class="commentBody">
                                <p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است. چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز و کاربردهای متنوع با هدف بهبود ابزارهای کاربردی می باشد. </p>
                                <div class="rates">
                                    <img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="comment">
                            <div class="commentHeader">
                                <img src="<?= $baseImagePath ?>/avatar.png" />
                                <div class="commentMeta">
                                    <h5>صمد سپهری</h5>
                                    <h6>نوع سفارش مشتری</h6>
                                </div>
                                <img src="<?= $baseImagePath ?>/3003955.png" />
                            </div>
                            <div class="commentBody">
                                <p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است. چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز و کاربردهای متنوع با هدف بهبود ابزارهای کاربردی می باشد. </p>
                                <div class="rates">
                                    <img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="comment">
                            <div class="commentHeader">
                                <img src="<?= $baseImagePath ?>/avatar.png" />
                                <div class="commentMeta">
                                    <h5>صمد سپهری</h5>
                                    <h6>نوع سفارش مشتری</h6>
                                </div>
                                <img src="<?= $baseImagePath ?>/3003955.png" />
                            </div>
                            <div class="commentBody">
                                <p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است. چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز و کاربردهای متنوع با هدف بهبود ابزارهای کاربردی می باشد. </p>
                                <div class="rates">
                                    <img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="comment">
                            <div class="commentHeader">
                                <img src="<?= $baseImagePath ?>/avatar.png" />
                                <div class="commentMeta">
                                    <h5>صمد سپهری</h5>
                                    <h6>نوع سفارش مشتری</h6>
                                </div>
                                <img src="<?= $baseImagePath ?>/3003955.png" />
                            </div>
                            <div class="commentBody">
                                <p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است. چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز و کاربردهای متنوع با هدف بهبود ابزارهای کاربردی می باشد. </p>
                                <div class="rates">
                                    <img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" /><img src="<?= $baseImagePath ?>/1828961.png" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            ?>
            <div class="sections">
                <div class="sectionTitle3">
                    <div class="titlestyle2">
                        <h1>جدیدترین مطالب سایت</h1>
                        <div class="titlestyles2">
                            <div class="style3"></div><div class="style4"></div>
                        </div>
                    </div>
                    <a href="#">مشاهده همه <img src="<?= $baseImagePath ?>/Group 26163.png" /></a>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="rececntPost">
                            <img src="<?= $baseImagePath ?>/استارت-آپ‌های-حوزه-روستایی.png" />
                            <div class="contentBody">
                                <h5>لورم اپیسوم متن ساختنگی تیم طراحی سپهر پلاس برای قسمت عنوان وبلاگ</h5>
                                <p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است برای زیبا سازی مطالب</p>
                                <div class="contentFoooter">
                                    <div class="postAuth">
                                        <img src="<?= $baseImagePath ?>/avatar.png" />
                                        <h5>صمد سپهری</h5>
                                    </div>
                                    <div class="postDate">
                                        <img src="<?= $baseImagePath ?>/Group 26154.png" />
                                        <h5>یک دقیقه پیش</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="rececntPost">
                            <img src="<?= $baseImagePath ?>/استارت-آپ‌های-حوزه-روستایی.png" />
                            <div class="contentBody">
                                <h5>لورم اپیسوم متن ساختنگی تیم طراحی سپهر پلاس برای قسمت عنوان وبلاگ</h5>
                                <p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است برای زیبا سازی مطالب</p>
                                <div class="contentFoooter">
                                    <div class="postAuth">
                                        <img src="<?= $baseImagePath ?>/avatar.png" />
                                        <h5>صمد سپهری</h5>
                                    </div>
                                    <div class="postDate">
                                        <img src="<?= $baseImagePath ?>/Group 26154.png" />
                                        <h5>یک دقیقه پیش</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="rececntPost">
                            <img src="<?= $baseImagePath ?>/استارت-آپ‌های-حوزه-روستایی.png" />
                            <div class="contentBody">
                                <h5>لورم اپیسوم متن ساختنگی تیم طراحی سپهر پلاس برای قسمت عنوان وبلاگ</h5>
                                <p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است برای زیبا سازی مطالب</p>
                                <div class="contentFoooter">
                                    <div class="postAuth">
                                        <img src="<?= $baseImagePath ?>/avatar.png" />
                                        <h5>صمد سپهری</h5>
                                    </div>
                                    <div class="postDate">
                                        <img src="<?= $baseImagePath ?>/Group 26154.png" />
                                        <h5>یک دقیقه پیش</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            */
            ?>
            <div class="row sections">
                <?= BannerWidget::widget(['position' => Banner::POSITION_SITE_HOME_AFTER_ONSALE]) ?>
            </div>
            <?php
            /*
           <div class="sections">
               <div class="sectionTitle3">
                   <div class="titlestyle2">
                       <h1>بازدید های اخیر شما</h1>
                       <div class="titlestyles2">
                           <div class="style3"></div><div class="style4"></div>
                       </div>
                   </div>
                   <a href="#">مشاهده همه <img src="<?= $baseImagePath ?>/Group 26163.png" /></a>
               </div>
               <div class="row">
                   <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                       <div class="recentView">
                           <div class="offer">17% تخفیف</div>
                           <div class="recentImg">
                               <img src="<?= $baseImagePath ?>/product.png" />
                               <div class="recentMeta">
                                   <span><img src="<?= $baseImagePath ?>/Group 26165.png" />افزودن به سبد خرید</span>
                                   <i class="far fa-heart"></i>
                               </div>
                           </div>
                           <h5>اسم محصول مورد نظر شما</h5>
                           <span>87,000 تومان</span>
                       </div>
                   </div>
                   <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                       <div class="recentView">
                           <div class="offer">17% تخفیف</div>
                           <div class="recentImg">
                               <img src="<?= $baseImagePath ?>/product.png" />
                               <div class="recentMeta">
                                   <span><img src="<?= $baseImagePath ?>/Group 26165.png" />افزودن به سبد خرید</span>

                                   <i class="far fa-heart"></i>
                               </div>
                           </div>
                           <h5>اسم محصول مورد نظر شما</h5>
                           <span class="lastprice">87,000 تومان</span>
                           <span class="offPrice">67,000 تومان</span>
                       </div>
                   </div>
                   <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                       <div class="recentView">
                           <div class="offer">17% تخفیف</div>
                           <div class="recentImg">
                               <img src="<?= $baseImagePath ?>/product.png" />
                               <div class="recentMeta">
                                   <span><img src="<?= $baseImagePath ?>/Group 26165.png" />افزودن به سبد خرید</span>
                                   <i class="far fa-heart"></i>
                               </div>
                           </div>
                           <h5>اسم محصول مورد نظر شما</h5>
                           <span>87,000 تومان</span>
                       </div>
                   </div>
                   <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                       <div class="recentView">
                           <div class="offer">17% تخفیف</div>
                           <div class="recentImg">
                               <img src="<?= $baseImagePath ?>/product.png" />
                               <div class="recentMeta">
                                   <span><img src="<?= $baseImagePath ?>/Group 26165.png" />افزودن به سبد خرید</span>
                                   <i class="far fa-heart"></i>
                               </div>
                           </div>
                           <h5>اسم محصول مورد نظر شما</h5>
                           <span>87,000 تومان</span>
                       </div>
                   </div>
               </div>
           </div>
            */ ?>
        </div>
    </div>

    <div class="container-fluid">
        <div class="main">
            <div class="sections">
                <h1 class="sectionTitle">جدیدترین محصولات فروشگاه</h1>
                <span class="cricle-menu"></span>
                <?= ProductByCategoryWidget::widget([
                    'category_id' => 19,
                    'moreUrl' => Url::to(['product/index', 'ProductSearch' => ['category_id' => 19]])
                ]) ?>
            </div>
        </div>

    </div>

<?php
$this->registerJS("
$('.productCats').click(function(){
    window.location = $(this).find('a').attr('href');
})

");