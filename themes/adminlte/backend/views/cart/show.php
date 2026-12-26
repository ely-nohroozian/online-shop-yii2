<?php

use common\components\shop\DiscountComponent;
use common\components\shop\BascketComponent;

if (!empty($results)) { ?>
    <main class="cart-page default">
        <div class="container">
            <div class="row">
                <div class="cart-page-content col-xl-9 col-lg-8 col-md-12 order-1">
                    <div class="cart-page-title">
                        <h1>سبد خرید</h1>
                    </div>
                    <div class="table-responsive checkout-content default">
                        <table class="table">
                            <tbody>
                            <?php
                            foreach ($results as $result) {
                                ?>
                                <tr class="checkout-item" data-id="<?= $result->id ?>">
                                    <td>
                                        <img src="<?= $result->product->defaultImage ?>"
                                             alt="">
                                        <button class="checkout-btn-remove" data-id="<?= $result->id ?>"></button>
                                    </td>
                                    <td>
                                        <h3 class="checkout-title">
                                            <?= \yii\helpers\Html::a($result->product->name, \yii\helpers\Url::to(['product/view', 'id' => $result->product_id])) ?>
                                        </h3>
                                        <?php
                                        if (!empty($result->items)) {
                                            foreach (json_decode($result->items) as $item) {
                                                $property = \common\models\property\ProductPropertyAssign::findOne(['id' => $item]);
                                                echo $property->propertyValue->value . ' ';
                                            }

                                        }
                                        ?>
                                    </td>
                                    <td> <?= $result->count ?> عدد</td>
                                    <td>قیمت واحد <?= $result->price ?> تومان</td>
                                    <td style="color: red">
                                        <?php
                                        $discount = DiscountComponent::checkDiscount($result->product_id, $result->price, $result->count);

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
                </div>
                <aside class="cart-page-aside col-xl-3 col-lg-4 col-md-6 center-section order-2">
                    <div class="checkout-aside">
                        <div class="checkout-summary">
                            <div class="checkout-summary-main">
                                <ul class="checkout-summary-summary">
                                    <li><span>مبلغ کل (<?= count($results) ?> کالا)</span><span>
                                            <?= BascketComponent::totalAmoutWithoutDiscount() ?>
                                            تومان</span></li>
                                    <li><span> مبلغ تخفیف </span><span>
                                            <?= BascketComponent::totalDiscount() ?>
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
                                            <?= \yii\helpers\Html::a(\yii\helpers\Html::button( 'ادامه ثبت سفارش' . ' <i class="now-ui-icons shopping_basket"></i>',['class' => 'dk-btn dk-btn-info']), \yii\helpers\Url::to(['cart/address-list'] , )) ?>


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

<?php
$delUrl = \yii\helpers\Url::to(['cart/delete']);
$delCartJS = <<< JS
$("body").on("click" , ".checkout-btn-remove" , function(){
    
    var _cartId = $(this).data("id");
  $.ajax({
        url: '$delUrl',
        type: 'POST',
        data: {
            _cartId : _cartId , 
        },
        success: function (data) {
            if(data){
              
               location.reload();
               
            }
            
        },
        
    });
});
JS;
$this->registerJs($delCartJS);

