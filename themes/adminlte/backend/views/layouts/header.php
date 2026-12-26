<?php
use \yii\helpers\Url;
use \common\models\property\PropertyName;
use yii\bootstrap4\Html;
?>
<header class="main-header default">
    <div class="container">
        <div class="row">
            <div class="col-lg-2 col-md-3 col-sm-4 col-5">
                <div class="logo-area default">
                    <a href="#">
                        <img src="<?= $baseImagePath ?>/logo.png" alt="">
                    </a>
                </div>
            </div>
            <div class="col-lg-6 col-md-5 col-sm-8 col-7">
                <div class="search-area default">
                    <form action="" class="search">
                        <input type="text" placeholder="نام کالا، برند و یا دسته مورد نظر خود را جستجو کنید…">
                        <button type="submit"><img src="<?= $baseImagePath ?>/search.png" alt=""></button>
                    </form>
                </div>
            </div>
            <div class="col-md-4 col-sm-12">
                <?php
                if (Yii::$app->user->isGuest) { ?>
                    <div class="user-login dropdown">
                        <a href="#" class="btn btn-neutral dropdown-toggle" data-toggle="dropdown"
                           id="navbarDropdownMenuLink1">
                            ورود / ثبت نام
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink1">
                            <div class="dropdown-item">
                                <a href="<?= \yii\helpers\Url::to(['site/login']) ?>" class="btn btn-info">ورود
                                    به <?= Yii::$app->shop->getName() ?></a>
                            </div>
                            <div class="dropdown-item font-weight-bold">
                                <span>کاربر جدید هستید؟</span> <a class="register"
                                                                  href="<?= \yii\helpers\Url::to(['site/signup']) ?>">ثبت‌نام</a>
                            </div>
                        </ul>
                    </div>

                <?php } else { ?>
                    <div class=" dropdown">
                        <a href="#">
                            ورود به پنل کاربری
                            <i class="fa fa-user"></i>
                        </a>

                    </div>
                <?php } ?>
                <div class="cart dropdown">
                    <a href="<?= \yii\helpers\Url::to(['cart/show']) ?>" class="btn dropdown-toggle"
                       data-toggle="dropdown" id="navbarDropdownMenuLink1">
                        <i class="now-ui-icons shopping_cart-simple"></i>
                        سبد خرید
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink1">
                        <div class="basket-header">
                            <div class="basket-total">
                                <span>مبلغ کل خرید:</span>
                                <span> <?= \common\components\shop\BascketComponent::totalAmoutWithoutDiscount() ?></span>
                                <span> تومان</span>
                            </div>
                            <a href="<?= \yii\helpers\Url::to(['cart/show']) ?>" class="basket-link">
                                <span>مشاهده سبد خرید</span>
                                <div class="basket-arrow"></div>
                            </a>
                        </div>
                        <ul class="basket-list">
                            <?php
                            $carts = \common\components\shop\BascketComponent::showBascket(3);
                            if (!empty($carts)) {
                                foreach ($carts as $cart) { ?>

                                    <li>
                                        <a href="#" class="basket-item">
                                            <button class="checkout-btn-remove" data-id="<?= $cart->id ?>"></button>
                                            <div class="basket-item-content">
                                                <div class="basket-item-image">
                                                    <img alt="" src="<?= $baseImagePath ?>/cart/2324935.jpg">
                                                </div>
                                                <div class="basket-item-details">
                                                    <div class="basket-item-title">
                                                        <?= $cart->product->name ?>
                                                    </div>

                                                    <div class="basket-item-params">
                                                        <div class="basket-item-props">
                                                            <span> <?= $cart->count ?> عدد</span>

                                                        </div>
                                                    </div>

                                                </div>

                                            </div>
                                        </a>
                                    </li>

                                <?php }
                            }
                            ?>
                        </ul>
                        <a href="#" class="basket-submit">ورود و ثبت سفارش</a>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <nav class="main-menu">
        <div class="container">
            <ul class="list float-right">

                <?php
                $menu = [
                    'items' => [
                        ['label' => ' فروشگاه ', 'url' => ['/site/contact'], 'items' => [
                            ['label' => "لیست فروشگاه", 'url' => ['shop/index']],
                            ['label' => 'تعریف فروشگاه', 'url' => ['shop/create']],
                        ]],
                        ['label' => 'کاربران', 'url' => ['/site/contact'], 'items' => [
                            ['label' => "لیست کاربران", 'url' => ['user/index']],
                            ['label' => 'تعریف کاربر', 'url' => ['user/create']],
                        ]],
                        ['label' => 'اسلایدر', 'url' => ['/site/contact'], 'items' => [
                            ['label' => "لیست اسلایدر", 'url' => ['slider/index']],
                            ['label' => 'تعریف اسلایدر', 'url' => ['slider/create']],
                        ]],
                        ['label' => 'دسته بندی', 'items' => [
                            ['label' => "لیست دسته بندی", 'url' => ['category/index']],
                            ['label' => 'تعریف دسته بندی', 'url' => ['category/create']],
                            ['label' => 'ویژگی های دسته بندی ها', 'url' => ['category/property']],
                        ]],
                        ['label' => 'محصولات', 'items' => [
                            ['label' => "لیست محصولات", 'url' => ['product/index']],
                            ['label' => 'تعریف محصول', 'url' => ['product/create']],
                            ['label' => 'ویژگی های دسته بندی ها', 'url' => ['property/index', 'type' => PropertyName::TYPE_SELECTIVE]],
                            ['label' => 'ویژگی های متنی', 'url' => ['property/index', 'type' => PropertyName::TYPE_TEXT]],
                        ]],

//                        Yii::$app->user->isGuest ? (
//                        ['label' => 'Login', 'url' => ['/site/login']]
//                        ) : (
//                            '<li>'
//                            . Html::beginForm(['/site/logout'], 'post')
//                            . Html::submitButton(
//                                'Logout (' . Yii::$app->user->identity->username . ')',
//                                ['class' => 'btn btn-link logout']
//                            )
//                            . Html::endForm()
//                            . '</li>'
//                        )
                    ],];
                foreach ($menu['items'] as $item){
                    echo '<li class="list-item list-item-has-children mega-menu mega-menu-col-1">';
                    echo '<a class="nav-link" href="#">'.$item['label'].'</a>';
                    if(isset($item['label'])){
                        echo '<ul class="sub-menu nav">';
                        echo '<li class="list-item list-item-has-children">';
                        echo '<ul class="sub-menu nav">';
                        foreach ($item['items'] as $subItem){
                            echo '<li class="list-item">
                                    <a class="nav-link" href="'.Url::to($subItem['url']).'">'.$subItem['label'].'</a>
                                </li>';
                        }
                        echo '</ul>';
                        echo '</li>';
                        echo '</ul>';
                    }
                    echo '</li>';
                }
                ?>




                <li class="list-item amazing-item">
                    <a class="nav-link" href="#" target="_blank">شگفت‌انگیزها</a>
                </li>
            </ul>
        </div>
    </nav>
</header>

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