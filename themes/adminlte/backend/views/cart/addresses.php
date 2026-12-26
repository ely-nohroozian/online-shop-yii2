<?php

use common\components\shop\BascketComponent;
use common\components\shop\DiscountComponent;

?>
<style>
    .box-address {
        background-color: white;
        border-radius: 5px;
        margin: 5px;
        padding: 5px;
        border: 1px solid #ece3e3;
        height: 300px;
        overflow: hidden;

    }
    .box-address-new {
        background-color: white;
        border-radius: 5px;
        margin: 5px;
        padding: 5px;
        border: 2px dashed #ece3e3;
        height: 300px;
        overflow: hidden;

    }


    .box-address div {
        padding-right: 10px;
        margin-top: 5px;
    }
    .box-address-new h5 a{
        padding-right: 10px;
        margin-top: 5px;
        color: gray;
    }
</style>
<main class="cart-page default">
    <div class="container">
        <div class="row">
            <div class="cart-page-content col-xl-9 col-lg-8 col-md-12 order-1">

                <div class="cart-page-title">
                    <h1>انتخاب آدرس</h1>
                </div>
                <div class="container">
                    <div class="row">
                        <?php
                        if (!empty($addresses)) {
                            foreach ($addresses as $address) { ?>
                                <div class="col-md-3 box-address">

                                    <h3 class="checkout-title">
                                        <input type="radio" id="<?= $address->id ?>" name="address">
                                        <?= $address->title ?>
                                    </h3>
                                    <div>
                                        <i class="fa fa-user"></i>
                                        <?= $address->receiver ?>
                                    </div>
                                    <div>
                                        <i class="fa fa-map-marker"></i>
                                        <?= $address->address ?>
                                    </div>
                                    <div>
                                        <i class="fa fa-phone"></i>
                                        <?= $address->phone ?>
                                    </div>
                                    <div>
                                        <i class="fa fa-envelope"></i>
                                        <?= $address->postalcode ?>
                                    </div>


                                </div>
                            <?php }

                        } ?>


                        <div class="col-md-3 box-address-new">

                           <h5 class="text-center" style="margin-top:80px">
                              <a href="<?= \yii\helpers\Url::to(['address/form' ])?>">
                                  ثبت آدرس جدید
                                  <i class="fa fa-plus"></i>
                              </a>
                           </h5>
                        </div>
                    </div>
                </div>
            </div>
            <aside class="cart-page-aside col-xl-3 col-lg-4 col-md-6 center-section order-2">
                <div class="checkout-aside">
                    <div class="checkout-summary">
                        <div class="checkout-summary-main">
                            <ul class="checkout-summary-summary">
                                <li><span>مبلغ کل </span><span>
                                            <?= BascketComponent::totalAmoutWithoutDiscount() ?>
                                            تومان</span></li>
                                <li><span> مبلغ تخفیف </span><span>
                                            <?= BascketComponent::totalAmoutDiscount() ?>
                                            تومان</span></li>
                                <li>
                                    <span>هزینه ارسال</span>
                                    <span>وابسته به آدرس<span class="wiki wiki-holder"><span
                                                    class="wiki-sign"></span>
                                                    <div class="wiki-container js-dk-wiki is-right">
                                                        <div class="wiki-arrow"></div>
                                                        <p class="wiki-text">
                                                            هزینه ارسال مرسولات می‌تواند وابسته به شهر و آدرس گیرنده
                                                            متفاوت باشد. در
                                                            صورتی که هر
                                                            یک از مرسولات حداقل ارزشی برابر با ۱۰۰هزار تومان داشته باشد،
                                                            آن مرسوله
                                                            بصورت رایگان
                                                            ارسال می‌شود.<br>
                                                            "حداقل ارزش هر مرسوله برای ارسال رایگان، می تواند متغیر
                                                            باشد."
                                                        </p>
                                                    </div>
                                                </span></span>
                                </li>
                            </ul>
                            <div class="checkout-summary-devider">
                                <div></div>
                            </div>
                            <div class="checkout-summary-content">
                                <div class="checkout-summary-price-title">مبلغ قابل پرداخت:</div>
                                <div class="checkout-summary-price-value">
                                    <span class="checkout-summary-price-value-amount"><?= BascketComponent::mustPayAmount() ?></span>تومان
                                </div>
                                <a href="#" class="selenium-next-step-shipping">
                                    <div class="parent-btn">
                                        <?= \yii\helpers\Html::a(\yii\helpers\Html::button('ادامه ثبت سفارش' . ' <i class="now-ui-icons shopping_basket"></i>', ['class' => 'dk-btn dk-btn-info']), \yii\helpers\Url::to(['cart/buy'],)) ?>


                                    </div>
                                </a>
                                <div>
                                            <span>
                                                کالاهای موجود در سبد شما ثبت و رزرو نشده‌اند، برای ثبت سفارش مراحل بعدی
                                                را تکمیل
                                                کنید.
                                            </span>
                                    <span class="wiki wiki-holder"><span class="wiki-sign"></span>
                                                <div class="wiki-container is-right">
                                                    <div class="wiki-arrow"></div>
                                                    <p class="wiki-text">
                                                        محصولات موجود در سبد خرید شما تنها در صورت ثبت و پرداخت سفارش
                                                        برای شما رزرو
                                                        می‌شوند. در
                                                        صورت عدم ثبت سفارش، دیجی کالا هیچگونه مسئولیتی در قبال تغییر
                                                        قیمت یا موجودی
                                                        این کالاها
                                                        ندارد.
                                                    </p>
                                                </div>
                                            </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="checkout-feature-aside">
                        <ul>
                            <li class="checkout-feature-aside-item checkout-feature-aside-item-guarantee">
                                هفت روز
                                ضمانت تعویض
                            </li>
                            <li class="checkout-feature-aside-item checkout-feature-aside-item-cash">
                                پرداخت در محل با
                                کارت بانکی
                            </li>
                            <li class="checkout-feature-aside-item checkout-feature-aside-item-express">
                                تحویل اکسپرس
                            </li>
                        </ul>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</main>