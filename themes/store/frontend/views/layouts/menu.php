<?php

use common\models\Category;
use common\settings\shop\Category as CategorySetting;
use yii\helpers\Url;

?>

<ul>
    <li>
        <a href="<?= Url::to(['site/index']) ?>"><i class="fa fa-home"></i>صفحه اصلی</a>
    </li>
    <?php
    $categorySetting = (int)CategorySetting::getConfig('main_category');
    $categories = Category::find()->andWhere(['parent_id' => $categorySetting])->all();
    foreach ($categories as $category) {
    ?>
    <li>
        <a href="<?=Url::to(['product/index' , 'ProductSearch' => ['category_id' => $category->id]])?>"><?= $category->name ?><i class="fa fa-chevron-down"></i></a>
        <div class="megamenu">
            <div class="row">
                <div class="col-lg-9 col-md-9">
                    <ul>
                        <?php
                        $categoryList = [];
                        $subCats = $category->childs;
                        foreach ($subCats as $subCat) {
                            $categoryList[] = [
                                'title' => $subCat->name,
                                'id' => $subCat->id,
                                'is_cat' => true,
                            ];
                            $endLevels = $subCat->childs;
                            if (!empty($subCats)) {
                                foreach ($endLevels as $endLevel){
                                    $categoryList[] = [
                                        'title' => $endLevel->name,
                                        'id' => $endLevel->id,
                                        'is_cat' => false,
                                    ];
                                }

                            }
                        }

                        foreach ($categoryList as $cat){
                            ?>
                            <li class="<?=($cat['is_cat'])?" asli ":" ";?>"><a href="<?=Url::to(['product/index', 'ProductSearch' => ['category_id' => $cat['id']]])?>"><?=$cat['title']?></a></li>
                            <?php
                        }
                        ?>

                    </ul>
                </div>

                <div class="col-lg-3 col-md-3" style="display: flex;justify-content: center;align-items: center;">
                    <img src="<?= $category->getIconUrl(150) ?>">
                </div>
            </div>
        </div>
    </li>
        <?php
    }
    ?>
    <li>
        <a href="<?=Url::to(['site/contactus'])?>"><i class="fa fa-phone"></i>تماس با ما</a>
    </li>
</ul>
