<?php

use common\components\shop\DiscountComponent;
use common\components\shop\BascketComponent;

if (!empty($factor)) { ?>
    <main class="cart-page default">
        <div class="container">
            <div class="row">
                <div class="cart-page-content col-xl-12 col-lg-12 col-md-12 order-1">
                    <div class="cart-page-title">
                        <h1> پرداخت </h1>
                    </div>

                    <?php
                    if ($factor->payment_type == \common\models\buy\Factor::PAYMENT_TYPE_ONLINE) {
                        ?>
                    <div class="checkout-content default">
                        <p class="p-3">
                            مشتری گرامی جهت تممیل فرآیند و ارسال به بانک بر روی پرداخت آنلاین کلیک فرمایید
                        </p>
                        <div class="text-center">
                            <a  href='<?=\yii\helpers\Url::to(['payment/go' ,'id' => $factor->id])?>' class="btn btn-success">پرداخت آنلاین</a>
                        </div>
                    </div>
                        <?php
                    } else {
                        ?>
                        <div class="checkout-content default">
                            <p class="p-3">مشتری گرامی جهت تکمیل فرآیند خرید لطفا مبلغ را به کارت زیر واریز نموده و
                                رسید آن را برای ما ارسال کنید
                                <br>
                                برای ارسال رسید میتوانید یکی از روش های زیر را انتخاب کنید :
                            </p>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="box-address">
                                    <h3 class="checkout-title  px-2">
                                        <i class="fa fa-fw fa-internet-explorer"></i>
                                        ارسال از طریق سایت</h3>
                                    <div>

                                        تصویر فیش خود را از طریق فرم زیر برای ما ارسال نمایید :
                                    </div>
                                    <label for="upload-fish" class="upload-here py-5 my-5 text-center">
                                        انتخاب رسید واریزی
                                        <input id="upload-fish" type="file" class="d-none">
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="box-address">
                                    <h3 class="checkout-title px-2">
                                        <i class="fa fa-whatsapp"></i>
                                        ارسال به واتس آپ </h3>
                                    <div>

                                        از طریق نرم افزار واتس آپ تصویر فیش واریزی خود را به شماره 09120000000 ارسال
                                        فرمایید

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="box-address">
                                    <h3 class="checkout-title px-2">
                                        <i class="fa fa-phone"></i>

                                        تماس تلفنی </h3>
                                    <div>
                                        از طریق نرم افزار واتس آپ تصویر فیش واریزی خود را به شماره 09120000000 ارسال
                                        فرمایید

                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php

                    }
                    ?>
                    <div class="checkout-content default">
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php } ?>


