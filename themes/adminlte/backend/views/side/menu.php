<?php
use \yii\bootstrap\NavBar;
use \yii\bootstrap\Nav;
use yii\bootstrap4\Html;
use \common\models\property\PropertyName;
?>
<div class="responsive-profile-menu show-md">
    <div class="btn-group">
        <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true"
                aria-expanded="false">
            <i class="fa fa-navicon"></i>
            حساب کاربری شما
        </button>
        <div class="dropdown-menu dropdown-menu-right text-right">
            <a href="profile.html" class="dropdown-item active-menu">
                <i class="now-ui-icons users_single-02"></i>
                پروفایل
            </a>
            <a href="profile-orders.html" class="dropdown-item">
                <i class="now-ui-icons shopping_basket"></i>
                همه سفارش ها
            </a>
            <a href="profile-orders-return.html" class="dropdown-item">
                <i class="now-ui-icons files_single-copy-04"></i>
                درخواست مرجوعی
            </a>
            <a href="profile-favorites.html" class="dropdown-item">
                <i class="now-ui-icons ui-2_favourite-28"></i>
                لیست علاقمندی ها
            </a>
            <a href="profile-personal-info.html" class="dropdown-item">
                <i class="now-ui-icons business_badge"></i>
                اطلاعات شخصی
            </a>
        </div>
    </div>
</div>

<div class="profile-menu hidden-md">
    <div class="profile-menu-header">حساب کاربری شما</div>
    <ul class="profile-menu-items">
        <li>
            <a href="profile.html" class="active">
                <i class="now-ui-icons users_single-02"></i>
                پروفایل
            </a>
        </li>
        <li>
            <a href="profile-orders.html">
                <i class="now-ui-icons shopping_basket"></i>
                همه سفارش ها
            </a>
        </li>
        <li>
            <a href="profile-orders-return.html">
                <i class="now-ui-icons files_single-copy-04"></i>
                درخواست مرجوعی
            </a>
        </li>
        <li>
            <a href="profile-favorites.html">
                <i class="now-ui-icons ui-2_favourite-28"></i>
                لیست علاقمندی ها
            </a>
        </li>
        <li>
            <a href="profile-personal-info.html">
                <i class="now-ui-icons business_badge"></i>
                اطلاعات شخصی
            </a>
        </li>
    </ul>
</div>
<?php
echo Nav::widget([
    'options' => [
            'class' => 'list float-right',
        'itemOptions' => ['class' => 'list float-right']
    ],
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
            ['label' => 'ویژگی های دسته بندی ها', 'url' => ['property/index' ,'type' => PropertyName::TYPE_SELECTIVE]],
            ['label' => 'ویژگی های متنی', 'url' => ['property/index' ,'type' => PropertyName::TYPE_TEXT]],
        ]],

        Yii::$app->user->isGuest ? (
        ['label' => 'Login', 'url' => ['/site/login']]
        ) : (
            '<li>'
            . Html::beginForm(['/site/logout'], 'post')
            . Html::submitButton(
                'Logout (' . Yii::$app->user->identity->username . ')',
                ['class' => 'btn btn-link logout']
            )
            . Html::endForm()
            . '</li>'
        )
    ],
]);