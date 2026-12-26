<?php
use \themes\store\assets\AdminLteAsset;
use \yii\helpers\Url;
use themes\store\assets\StoreAsset;
$asset = StoreAsset::register($this);
$baseImagePath = $asset->baseUrl.'/img';

?>
<nav class="main-menu">
    <div class="container">
        <ul class="list float-right">
            <?php
            $category = Yii::$app->shop->getTreeCategory();
            foreach ($category as $cal_level0 ){
                echo '<li class="list-item list-item-has-children mega-menu mega-menu-col-5">';
                $topLink = (isset($cal_level0['children']) && is_array($cal_level0['children']))?"#":Url::to(['product/index', 'ProductSearch' => ['category_id' => $cal_level0['id']]]);
                echo ' <a class="nav-link" href="'.$topLink.'">'.$cal_level0['name'].'</a>';
                if(isset($cal_level0['children']) && is_array($cal_level0['children'])){
                    echo '<ul class="sub-menu nav">';
                    foreach ($cal_level0['children'] as $child_1){
                        echo '<li class="list-item list-item-has-children"><i class="now-ui-icons arrows-1_minimal-left"></i><a class="main-list-item nav-link" href="'.Url::to(['product/index', 'ProductSearch' => ['category_id' => $child_1['id']]]).'">'.$child_1['name'].'</a>';
                        if(isset($child_1['children']) && is_array($child_1['children'])){
                            echo '<ul class="sub-menu nav">';
                            foreach ($child_1['children'] as $child_2){
                                echo '<li class="list-item"><a class="nav-link" href="'.Url::to(['product/index', 'ProductSearch' => [ 'category_id' => $child_2['id']]]).'">'.$child_2['name'].'</a></li>';
                            }
                            echo '</ul>';
                        }
                        echo '</li>';
                    }
                    echo '</ul>';
                }
                echo '</li>';
            }
            ?>
            <?php /*
            <li class="list-item list-item-has-children mega-menu mega-menu-col-4">
                <a class="nav-link" href="#">کالای دیجیتال</a>

                <ul class="sub-menu nav">
                    <li class="list-item list-item-has-children">
                        <i class="now-ui-icons arrows-1_minimal-left"></i><a class="main-list-item nav-link"
                                                                             href="#">لوازم
                            جانبی گوشی</a>
                        <ul class="sub-menu nav">
                            <li class="list-item">
                                <a class="nav-link" href="#">کیف و کاور گوشی</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">پاور بانک</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">هندزفری،هدفون</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">پایه نگهدارنده گوشی</a>
                            </li>
                            <li class="list-item list-item-has-children">
                                <i class="now-ui-icons arrows-1_minimal-left"></i><a
                                        class="main-list-item nav-link" href="#">گوشی موبایل</a>
                                <ul class="sub-menu nav">
                                    <li class="list-item">
                                        <a class="nav-link" href="#">آیفون اپل</a>
                                    </li>
                                    <li class="list-item">
                                        <a class="nav-link" href="#">هوآوی</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="list-item">
                                <i class="now-ui-icons arrows-1_minimal-left"></i><a
                                        class="main-list-item nav-link" href="#">ساعت هوشمند</a>
                            </li>
                            <li class="list-item">
                                <i class="now-ui-icons arrows-1_minimal-left"></i><a
                                        class="main-list-item nav-link" href="#">اسپیکر بلوتوث و با سیم</a>
                            </li>
                        </ul>
                    </li>
                    <li class="list-item list-item-has-children">
                        <i class="now-ui-icons arrows-1_minimal-left"></i><a class="main-list-item nav-link"
                                                                             href="#">موبایل</a>
                        <ul class="sub-menu nav">
                            <li class="list-item">
                                <a class="nav-link" href="#">Apple</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">ASUS</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">HTC</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">LG</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Nokia</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Samsung</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Sony</a>
                            </li>
                        </ul>
                    </li>
                    <li class="list-item list-item-has-children">
                        <i class="now-ui-icons arrows-1_minimal-left"></i><a class="nav-link" href="#">تبلت
                            و کتابخوان</a>
                        <ul class="sub-menu nav">
                            <li class="list-item">
                                <a class="nav-link" href="#">Acer</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Amazon</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Apple</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">ASUS</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">HTC</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Samsung</a>
                            </li>
                        </ul>
                    </li>
                    <li class="list-item list-item-has-children">
                        <i class="now-ui-icons arrows-1_minimal-left"></i><a class="nav-link"
                                                                             href="#">دوربین</a>
                        <ul class="sub-menu nav">
                            <li class="list-item">
                                <a class="nav-link" href="#">Canon</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Casio</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Nikon</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Sony</a>
                            </li>
                        </ul>
                    </li>
                    <li class="list-item list-item-has-children">
                        <i class="now-ui-icons arrows-1_minimal-left"></i><a class="nav-link"
                                                                             href="#">کامپیوتر و تجهیزات
                            جانبی</a>
                        <ul class="sub-menu nav">
                            <li class="list-item">
                                <a class="nav-link" href="#">هارد دیسک</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">نمایشگر</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">مادر بورد</a></li>
                            <li class="list-item">
                                <a class="nav-link" href="#">پردازنده</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">کارت گرافیک</a>
                            </li>
                        </ul>
                    </li>
                    <img src="<?= $baseImagePath ?>/1636.png" alt="">
                </ul>
            </li>
            <li class="list-item list-item-has-children mega-menu mega-menu-col-5">
                <a class="nav-link" href="#">آرایشی،بهداشت و سلامت</a>
                <ul class="sub-menu nav">
                    <li class="list-item list-item-has-children">
                        <i class="now-ui-icons arrows-1_minimal-left"></i><a class="main-list-item nav-link"
                                                                             href="#">لوازم
                            جانبی گوشی</a>
                        <ul class="sub-menu nav">
                            <li class="list-item">
                                <a class="nav-link" href="#">کیف و کاور گوشی</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">پاور بانک</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">هندزفری،هدفون</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">پایه نگهدارنده گوشی</a>
                            </li>
                            <li class="list-item list-item-has-children">
                                <i class="now-ui-icons arrows-1_minimal-left"></i><a
                                        class="main-list-item nav-link" href="#">گوشی
                                    موبایل</a>
                                <ul class="sub-menu nav">
                                    <li class="list-item">
                                        <a class="nav-link" href="#">آیفون اپل</a>
                                    </li>
                                    <li class="list-item">
                                        <a class="nav-link" href="#">هوآوی</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="list-item">
                                <i class="now-ui-icons arrows-1_minimal-left"></i><a
                                        class="main-list-item nav-link" href="#">ساعت
                                    هوشمند</a>
                            </li>
                            <li class="list-item">
                                <i class="now-ui-icons arrows-1_minimal-left"></i><a
                                        class="main-list-item nav-link" href="#">اسپیکر
                                    بلوتوث و با سیم</a>
                            </li>
                        </ul>
                    </li>
                    <li class="list-item list-item-has-children">
                        <i class="now-ui-icons arrows-1_minimal-left"></i><a class="main-list-item nav-link"
                                                                             href="#">موبایل</a>
                        <ul class="sub-menu nav">
                            <li class="list-item">
                                <a class="nav-link" href="#">Apple</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">ASUS</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">HTC</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">LG</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Nokia</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Samsung</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Sony</a>
                            </li>
                        </ul>
                    </li>
                    <li class="list-item list-item-has-children">
                        <i class="now-ui-icons arrows-1_minimal-left"></i><a class="nav-link" href="#">تبلت
                            و کتابخوان</a>
                        <ul class="sub-menu nav">
                            <li class="list-item">
                                <a class="nav-link" href="#">Acer</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Amazon</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Apple</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">ASUS</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">HTC</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Samsung</a>
                            </li>
                        </ul>
                    </li>
                    <li class="list-item list-item-has-children">
                        <i class="now-ui-icons arrows-1_minimal-left"></i><a class="nav-link"
                                                                             href="#">دوربین</a>
                        <ul class="sub-menu nav">
                            <li class="list-item">
                                <a class="nav-link" href="#">Canon</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Casio</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Nikon</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Sony</a>
                            </li>
                        </ul>
                    </li>
                    <li class="list-item list-item-has-children">
                        <i class="now-ui-icons arrows-1_minimal-left"></i><a class="nav-link"
                                                                             href="#">کامپیوتر و تجهیزات
                            جانبی</a>
                        <ul class="sub-menu nav">
                            <li class="list-item">
                                <a class="nav-link" href="#">هارد دیسک</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">نمایشگر</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">مادر بورد</a></li>
                            <li class="list-item">
                                <a class="nav-link" href="#">پردازنده</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">کارت گرافیک</a>
                            </li>
                        </ul>
                    </li>
                    <img src="<?= $baseImagePath ?>/1636.png" alt="">
                </ul>
            </li>
            <li class="list-item list-item-has-children mega-menu mega-menu-col-5">
                <a class="nav-link" href="">خودرو،ابزار و اداری</a>
                <ul class="sub-menu nav">
                    <li class="list-item list-item-has-children">
                        <i class="now-ui-icons arrows-1_minimal-left"></i><a class="main-list-item nav-link"
                                                                             href="#">لوازم
                            جانبی گوشی</a>
                        <ul class="sub-menu nav">
                            <li class="list-item">
                                <a class="nav-link" href="#">کیف و کاور گوشی</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">پاور بانک</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">هندزفری،هدفون</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">پایه نگهدارنده گوشی</a>
                            </li>
                            <li class="list-item list-item-has-children">
                                <i class="now-ui-icons arrows-1_minimal-left"></i><a
                                        class="main-list-item nav-link" href="#">گوشی
                                    موبایل</a>
                                <ul class="sub-menu nav">
                                    <li class="list-item">
                                        <a class="nav-link" href="#">آیفون اپل</a>
                                    </li>
                                    <li class="list-item">
                                        <a class="nav-link" href="#">هوآوی</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="list-item">
                                <i class="now-ui-icons arrows-1_minimal-left"></i><a
                                        class="main-list-item nav-link" href="#">ساعت
                                    هوشمند</a>
                            </li>
                            <li class="list-item">
                                <i class="now-ui-icons arrows-1_minimal-left"></i><a
                                        class="main-list-item nav-link" href="#">اسپیکر
                                    بلوتوث و با سیم</a>
                            </li>
                        </ul>
                    </li>
                    <li class="list-item list-item-has-children">
                        <i class="now-ui-icons arrows-1_minimal-left"></i><a class="main-list-item nav-link"
                                                                             href="#">موبایل</a>
                        <ul class="sub-menu nav">
                            <li class="list-item">
                                <a class="nav-link" href="#">Apple</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">ASUS</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">HTC</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">LG</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Nokia</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Samsung</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Sony</a>
                            </li>
                        </ul>
                    </li>
                    <li class="list-item list-item-has-children">
                        <i class="now-ui-icons arrows-1_minimal-left"></i><a class="nav-link" href="#">تبلت
                            و کتابخوان</a>
                        <ul class="sub-menu nav">
                            <li class="list-item">
                                <a class="nav-link" href="#">Acer</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Amazon</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Apple</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">ASUS</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">HTC</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Samsung</a>
                            </li>
                        </ul>
                    </li>
                    <li class="list-item list-item-has-children">
                        <i class="now-ui-icons arrows-1_minimal-left"></i><a class="nav-link"
                                                                             href="#">دوربین</a>
                        <ul class="sub-menu nav">
                            <li class="list-item">
                                <a class="nav-link" href="#">Canon</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Casio</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Nikon</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">Sony</a>
                            </li>
                        </ul>
                    </li>
                    <li class="list-item list-item-has-children">
                        <i class="now-ui-icons arrows-1_minimal-left"></i><a class="nav-link"
                                                                             href="#">کامپیوتر و تجهیزات
                            جانبی</a>
                        <ul class="sub-menu nav">
                            <li class="list-item">
                                <a class="nav-link" href="#">هارد دیسک</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">نمایشگر</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">مادر بورد</a></li>
                            <li class="list-item">
                                <a class="nav-link" href="#">پردازنده</a>
                            </li>
                            <li class="list-item">
                                <a class="nav-link" href="#">کارت گرافیک</a>
                            </li>
                        </ul>
                    </li>
                    <img src="<?= $baseImagePath ?>/1636.png" alt="">
                </ul>
            </li>
            <li class="list-item">
                <a class="nav-link" href="#">مد و پوشاک</a>
            </li>
            <li class="list-item">
                <a class="nav-link" href="#">خانه و آشپزخانه</a>
            </li>
            <li class="list-item">
                <a class="nav-link" href="#">کتاب،لوازم تحریر</a>
            </li>
            <li class="list-item">
                <a class="nav-link" href="#">ورزش و سفر</a>
            </li>
            <li class="list-item">
                <a class="nav-link" href="#">وسایل نقلیه و صنعتی</a>
            </li>
            <li class="list-item amazing-item">
                <a class="nav-link" href="#" target="_blank">شگفت‌انگیزها</a>
            </li>
         */
         ?>
        </ul>
    </div>
</nav>
