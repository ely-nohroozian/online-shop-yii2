<div class="mobileHeaderList">
    <i id="closeMenu" class="fa fa-times"></i>
    <img src="assets/img/logo1.png"/>
    <ul>
        <li>
            <a href="/"><i class="fa fa-home"></i>صفحه اصلی</a>
        </li>
        <li>
            <a class="toggleDpDown" data-id="1"><i class="fa fa-database"></i>دسته بندی محصولات<span
                    class="fa fa-chevron-down"></span></a>
            <ul data-id="1">
                <?php

                use common\models\Category;
                use common\settings\shop\Category as CategorySetting;
                use yii\helpers\Url;

                $categorySetting = (int)CategorySetting::getConfig('main_category');
                $categories = Category::find()->andWhere(['parent_id' => $categorySetting])->all();
                foreach ($categories as $category) {
                    ?>
                    <li><a href="<?=Url::to(['product/index' , 'ProductSearch' => ['category_id' => $category->id]])?>"><?= $category->name ?></a></li>
                <?php } ?>
            </ul>
        </li>
        <li>
            <a href="#"><i class="fa fa-compass"></i>درباره ما</a>
        </li>
        <li>
            <a href="#"><i class="fa fa-phone"></i>تماس با ما</a>
        </li>
    </ul>
</div>