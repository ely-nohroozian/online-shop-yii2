<?php

use common\components\shop\DiscountComponent;
use common\components\shop\BascketComponent;

if (!empty($results)) { ?>
    <main class="cart-page default">
        <div class="container">
            <div class="row">
                <div class="cart-page-content col-xl-9 col-lg-8 col-md-12 order-1">
                    <div class="cart-page-title">
                        <h1>خلاصه سفارش</h1>
                    </div>
                    <div class="table-responsive checkout-content default">
                        <table class="table">
                            <tbody>
                            <?php
                            foreach ($results as $key=>$value) {
                                ?>
                                <tr class="checkout-item" data-id="<?= $value->id ?>">
                                    <td> <?= $key+1 ?></td>
                                    <td>
                                        <img src="<?= $value->product->defaultImage ?>"
                                             alt="">

                                    </td>
                                    <td>
                                        <h3 class="checkout-title">
                                            <?= \yii\helpers\Html::a($value->product->name, \yii\helpers\Url::to(['product/view', 'id' => $value->product_id])) ?>
                                        </h3>
                                        <?php
                                        if (!empty($value->items)) {
                                            foreach (json_decode($value->items) as $item) {
                                                $property = \common\models\property\ProductPropertyAssign::findOne(['id' => $item]);
                                                echo $property->propertyValue->value . ' ';
                                            }

                                        }
                                        ?>
                                    </td>
                                    <td> <?= $value->count ?> عدد</td>
                                    <td>قیمت واحد <?= $value->price ?> تومان</td>
                                    <td style="color: red">
                                        <?php
                                        $discount = DiscountComponent::checkDiscount($value->product_id, $value->price, $value->count);

                                        if ($discount) {
                                            ?>
                                            تخفیف  <?= $discount ?> تومان
                                            <?php
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php }
                            ?>
                            </tbody>
                        </table>


                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-12">
                            <div class="checkout-price-options">
                                <div class="checkout-price-options-form">
                                    <section class="checkout-price-options-container">
                                        <div class="checkout-price-options-header">
                                            <span>استفاده از کد تخفیف <?= Yii::$app->shop->getName() ?></span>
                                        </div>
                                        <div class="checkout-price-options-content">
                                            <p class="checkout-price-options-description">
                                                با ثبت کد تخفیف، مبلغ کد تخفیف از “مبلغ قابل پرداخت” کسر می&zwnj;شود.
                                            </p>
                                            <div class="checkout-price-options-row">
                                                <div class="checkout-price-options-form-field">
                                                    <label class="ui-input">
                                                        <input class="ui-input-field" value="" name="code" type="text" placeholder="مثلا 837A2CS">
                                                    </label>
                                                </div>
                                                <div class="checkout-price-options-form-button">
                                                    <button type="button" class="btn-primary">
                                                        ثبت


                                                        کد تخفیف
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </section>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-12">
                            <div class="checkout-price-options">
                                <div class="checkout-price-options-form">
                                    <section class="checkout-price-options-container">
                                        <div class="checkout-price-options-header">
                                            <span> انتخاب روش پرداخت </span>
                                        </div>
                                        <div class="checkout-price-options-content">

                                            <div class="checkout-price-options-row">
                                                <input type="radio" id="1" name="payment" value="">
                                                کارت به کارت
                                                <input type="radio" id="2" name="payment" value="">
                                                پرداخت اینترنتی
                                            </div>
                                        </div>
                                    </section>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <aside class="cart-page-aside col-xl-3 col-lg-4 col-md-6 center-section order-2">
                    <div class="checkout-aside">
                        <div class="checkout-summary">
                            <div class="checkout-summary-main">
                                <ul class="checkout-summary-summary">
                                    <li><span>مبلغ کل (<?= count($results) ?> کالا)</span><span>
                                            <?= number_format(BascketComponent::totalAmoutWithoutDiscount()) ?>
                                            تومان</span></li>
                                    <li><span> مبلغ تخفیف </span><span>
                                            <?= number_format(BascketComponent::totalDiscount()) ?>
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
                                            <?= \yii\helpers\Html::a(\yii\helpers\Html::button( 'ادامه ثبت سفارش' . ' <i class="now-ui-icons shopping_basket"></i>',['class' => 'dk-btn dk-btn-info']), \yii\helpers\Url::to(['payment'] , )) ?>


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
<?php } ?>


