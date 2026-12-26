<?php

use common\components\Access;
use common\models\group\GroupRules;
use \yii\helpers\Url;
use yii\web\ForbiddenHttpException;

$items = [
    ['label' => 'داشبورد', 'icon' => 'fas fa-chart-line', 'url' => ['dashboard/index'], 'active' => false],
    ['label' => 'مدیران', 'icon' => 'fas fa-user-lock', 'items' => [
        ['label' => 'مدیر جدید', 'url' => ['admin/create'],],
        ['label' => 'لیست مدیران', 'url' => ['admin/index'],],
        ['label' => 'گروه جدید', 'url' => ['auth/create'],],
        ['label' => 'لیست گروه ها ', 'url' => ['auth/index'],],
    ]],

    ['label' => 'کوپن ها', 'icon' => 'fas fa-percent', 'items' => [
        ['label' => 'کوپن جدید', 'url' => ['coupon/create'],],
        ['label' => 'لیست کوپن ها', 'url' => ['coupon/index'],],
    ]],

    ['label' => 'ارسال مرسوله', 'icon' => 'fas fa-box', 'items' => [
        ['label' => 'لیست درخواست ها', 'url' => ['delivery/index'],],
    ]],

    ['label' => 'تیکت ها', 'icon' => 'fas fa-question-circle', 'items' => [
//        ['label' => ' تیکت جدید', 'url' => ['ticket/create'],],
        ['label' => 'لیست تیکت ها', 'url' => ['ticket/index'],],
    ]],
    ['label' => 'حراجی ها', 'icon' => 'fas fa-percent', 'items' => [
        ['label' => 'حراجی جدید', 'url' => ['on-sale/create'],],
        ['label' => 'لیست حراجی ها', 'url' => ['on-sale/index'],],
    ]],
    ['label' => 'مشخصه های محصول', 'icon' => 'fas fa-code-branch', 'items' => [
        ['label' => 'مشخصه جدید', 'url' => ['property/create'],],
        ['label' => 'لیست مشخصه ها', 'url' => ['property/index'],],
    ]],

    ['label' => 'نظرات', 'icon' => 'fa fa-comment-alt', 'url' => ['product-comments/index'],],
    ['label' => 'درخواستی ها', 'icon' => 'fa fa-scroll', 'url' => ['product-requested/index'], 'active' => false],
    ['label' => 'خرید عمده', 'icon' => 'fa fa-scroll', 'url' => ['product-wholesale/index'], 'active' => false],


    ['label' => 'محصولات ترکیبی', 'icon' => 'fa fa-th-large', 'items' => [
        ['label' => 'افزودن', 'url' => ['product-package/create'],],
        ['label' => 'لیست محصولات', 'url' => ['product-package/index'],],
    ]],
    ['label' => 'محصولات', 'icon' => 'far fa-plus-square', 'items' => [
        ['label' => 'افزودن', 'url' => ['product/create'],],
        ['label' => 'لیست محصولات', 'url' => ['product/index'],],
        ['label' => 'محصولات پر فروش ', 'url' => ['best-sale/index'],],
       // ['label' => 'محصولات برگزیده', 'url' => ['property/index'],],
        ['label' => 'محصولات برگزیده', 'url' => ['product-best-score/index'],],
        ['label' => 'بازگشت به کیف پول', 'url' => ['product-chargeable/index'],],
        ['label' => 'فیلتر های شخصی', 'url' => ['product-filters/index'],],
        ['label' => 'تنظیمات', 'url' => ['product/setting'],],

    ]],

    ['label' => 'محدودیت فروش', 'icon' => 'fas fa-bookmark', 'items' => [
        ['label' => 'لیست محدودیت ها', 'url' => ['product-limit-sales/index'],],
        ['label' => 'افزودن محدودیت', 'url' => ['product-limit-sales/create'],],
    ]],
    ['label' => 'علاقه مندی ها', 'icon' => 'fas fa-bookmark', 'items' => [
        ['label' => 'بر اساس کاربر', 'url' => ['bookmark/user'],],
        ['label' => 'بر اساس محصول', 'url' => ['bookmark/product'],],
    ]],

    ['label' => 'آدرس ها', 'icon' => 'fas fa-map-signs', 'items' => [
        ['label' => 'لیست آدرس ها', 'url' => ['address/index'],],
    ]],
    ['label' => 'دسته بندی محصولات', 'icon' => 'fas fa-clone', 'items' => [
        ['label' => 'افزودن', 'url' => ['category/create'],],
        ['label' => 'لیست دسته ها', 'url' => ['category/index'],],
    ]],
    ['label' => 'اسلایدر', 'icon' => 'fas fa-square', 'items' => [
        ['label' => 'افزودن', 'url' => ['slider/create'],],
        ['label' => 'لیست اسلایدرها', 'url' => ['slider/index'],],

    ]],
    ['label' => 'بنر ها', 'icon' => 'fas fa-ad', 'items' => [
        ['label' => 'افزودن', 'url' => ['banner/create'],],
        ['label' => 'لیست بنرها', 'url' => ['banner/index'],],
        ['label' => 'طرح بنر موبایل', 'url' => ['banner/layout'],],
    ]],
    ['label' => 'کاربران', 'icon' => 'fas fa-user', 'items' => [
        ['label' => 'افزودن', 'url' => ['user/create'],],
        ['label' => 'لیست کاربران', 'url' => ['user/index'],],
    ]],
    ['label' => 'امتیاز ها', 'icon' => 'fa fa-star', 'url' => ['score/index'], 'active' => false],
    ['label' => 'خبرم کن', 'icon' => 'fa fa-bell', 'url' => ['product-alert/index'], 'active' => false],


    ['label' => 'ارتباط با ما', 'icon' => 'fa fa-phone-square', 'url' => ['contact-us/index'], 'active' => false],
    ['label' => 'فروشگاه', 'icon' => 'fa fa-shopping-basket', 'items' => [
        ['label' => 'سفارشات', 'url' => ['factor'],],
        ['label' => 'گزارشات', 'url' => ['user/index'],],
        ['label' => 'تنظیمات', 'url' => ['shop/setting'],],
    ]],

];
?>
    <ul id="main-menu-v" style="display: none" class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <?php
        $controller = Yii::$app->controller->id;
        $action = Yii::$app->controller->action->id;
        $currentUrl = $controller . "/" . $action;
        foreach ($items as $item) {
            $masterLink = (isset($item['url'])) ? ($item['url']) : "#";
            if ($masterLink == "#" || ($masterLink != "#" && Access::hasAccess($masterLink))) {
                ?>
                <li class="nav-item has-treeview ">
                    <a href="<?=Url::to($masterLink) ?>" class="nav-link">
                        <i class="nav-icon <?= isset($item['icon']) ? $item['icon'] : "fas fa-chart-pie" ?>"></i>
                        <p>
                            <?= $item['label'] ?>
                            <?php
                            if (isset($item['items']) && count($item['items'])) {
                                echo '<i class="fas fa-angle-left right "></i>';
                            }
                            ?>
                        </p>
                    </a>
                    <?php

                    if (isset($item['items'])) {

                        ?>
                        <ul class="nav nav-treeview">
                            <?php
                            foreach ($item['items'] as $subItem) {
                                $activeClass = "";

                                if ($currentUrl == $subItem['url'][0]) {
                                    $activeClass = " active ";
//                                        nav-item has-treeview menu-open
                                }

                                $itemUrl = (isset($subItem['url'])) ? ($subItem['url']) : "#";

                                if ($itemUrl != "#" && Access::hasAccess($itemUrl)) {

                                    ?>
                                    <li class="nav-item">
                                        <a href="<?= Url::to($itemUrl) ?>"
                                           class="nav-link <?= $activeClass ?>">
                                            <i class="<?= isset($subItem['icon']) ? $subItem['icon'] : "fas fa-angle-left" ?> nav-icon"></i>
                                            <p><?= $subItem['label']; ?></p>
                                        </a>
                                    </li>
                                    <?php
                                }

                            }
                            ?>
                        </ul>
                        <?php
                    }
                    ?>
                </li>
                <?php
            }

        }
        ?>
    </ul>

<?php
$js = <<<JS
$('.nav-link.active').parents('.has-treeview:first').addClass('menu-open');
$('ul.nav.nav-treeview').each(function() {
  if($(this).find('li').length == 0){
      $(this).parents('li.nav-item.has-treeview').hide();
  }
})
$('#main-menu-v').show();    

JS;
$this->registerJs($js);
