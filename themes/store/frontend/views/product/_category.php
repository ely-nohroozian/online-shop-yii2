<select name="ProductSearch[category_id]">
    <option> دسته بندی</option>
    <?php

    use common\models\Category;
    use common\settings\shop\Category as CategorySetting;

    $categorySetting = (int) CategorySetting::getConfig('main_category');
    $categories = Category::find()->andWhere(['parent_id' => $categorySetting])->all();
    foreach ($categories as $category) {
    ?>
    <option value="<?=$category->id?>"><?=$category->name;?></option>
    <?php
    }
    ?>
</select>