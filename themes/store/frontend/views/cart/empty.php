<!-- main -->
    <div class="container text-center">
        <div class="cart p-5">

            <img src="assets/img/4379958.png" class="mb-2">
            <div class="cart-empty-title">سبد خرید شما خالیست!</div>
            <?php
            if (Yii::$app->user->isGuest) { ?>
                <div class="parent-btn">
                    <a href="#" class="dk-btn dk-btn-success">
                        به حساب کاربری خود وارد شوید
                        <i class="fa fa-sign-in"></i>
                    </a>
                </div>
                <div class="cart-empty-url">
                    <span>کاربر جدید هستید؟</span>
                    <a href="#">ثبت‌نام در <?= Yii::$app->shop->getName() ?></a>
                </div>
            <?php
            }
            ?>
        </div>
    </div>

<!-- main -->