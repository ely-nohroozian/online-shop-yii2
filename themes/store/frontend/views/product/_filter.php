<?php

use \yii\bootstrap\Html;
use \common\settings\shop\Product as ProductSetting;
use \common\models\property\PropertyName;
use \common\models\property\PropertySelectiveValue;
use common\settings\shop\Category as CategorySetting;
use common\models\Category;
?>
<?= Html::activeHiddenInput($searchModel, 'sort', ['label' => false]); ?>
    <div class="filterManager" data-formid="<?= $form->getId() ?>">

        <?php
        /*
        ?>
         <div class="sidebar">
            <div class="sidebarContent">

            </div>
            <div class="sidebarHeader">
                <div class="titlestyle2">
                    <div class="SideBarTitle">
                        <div>
                            <img src="assets/img/Group 26160.png">
                            <h1>جدیدترین مطالب سایت</h1>
                        </div>
                        <i class="fa fa-chevron-up" data-id="1"></i>
                    </div>
                    <div class="titlestyles2">
                        <div class="style3"></div><div class="style4"></div>
                    </div>
                </div>
            </div>
            <div class="sidebarBody">
                <div class="ui-input ui-input--quick-search">
                    <?= \yii\bootstrap\Html::activeTextInput($searchModel, 'name', ['class' => 'ui-input-field ui-input-field--cleanable', 'placeholder' => 'نام محصول مورد نظر را بنویسید…']); ?>
                    <span class="ui-input-cleaner"></span>
                </div>
            </div>
        </div>
        */

        ?>
        <div class="sidebar">
            <div class="sidebarContent">
                <div class="sidebarHeader">
                    <div class="titlestyle2">
                        <div class="SideBarTitle">
                            <div>
                                <img src="assets/img/Group 26160.png">
                                <h1>دسته بندی</h1>
                            </div>
                            <i class="fa fa-chevron-up" data-id="1"></i>
                        </div>
                        <div class="titlestyles2">
                            <div class="style3"></div><div class="style4"></div>
                        </div>
                    </div>
                </div>
                <div class="sidebarBody checkBoxFilter" data-id="1">
                        <?php
//                        $category = Yii::$app->shop->getShopCategory();
                        $categorySetting = (int) CategorySetting::getConfig('main_category');
                        $category = Category::find()->andWhere(['parent_id' => $categorySetting])->all();
                        foreach ($category as $cat) {
                            $checked = (is_array($searchModel->category_id) && in_array($cat->id, $searchModel->category_id)) ? true : false;
                            ?>

                            <div >
                                <label class="checkboxC" for="<?= 'filter_cat_' . $cat->id ?>">
                                    <?= $cat->name ?>
                                    <?= Html::activeCheckbox($searchModel, 'category_id[]', ['id' => 'filter_cat_' . $cat->id, 'value' => $cat->id, 'label' => false, 'checked' => $checked]) ?>
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                        <?php } ?>

                </div>
            </div>
        </div>


        <?php
        $activeFilters = ProductSetting::getConfig('active_filter',[]);
        foreach ($activeFilters as $index => $peropertyFilter){
            $propertyObject = PropertyName::findOne($peropertyFilter);
            ?>
            <div class="sidebar">
                <div class="sidebarContent">
                    <div class="sidebarHeader">
                        <div class="titlestyle2">
                            <div class="SideBarTitle">
                                <div>
                                   <h1><?=($propertyObject)?$propertyObject->name:""?></h1>
                                </div>
                                <i class="fa fa-chevron-up" data-id="<?=$index+5?>"></i>
                            </div>
                            <div class="titlestyles2">
                                <div class="style3"></div><div class="style4"></div>
                            </div>
                        </div>
                    </div>
                    <div class="sidebarBody checkBoxFilter" data-id="<?=$index+5?>">
                        <?php
                        $propertyValues = PropertySelectiveValue::find()
                            ->where(['property_id' => $peropertyFilter])
                            ->all();

                        foreach ($propertyValues as $value) {
                            $checked = false;
                            if(is_array($searchModel->property_id)){
                                $peropertyValue = array_filter($searchModel->property_id);
                                if(
                                    isset($peropertyValue[$peropertyFilter]) &&
                                    isset($peropertyValue[$peropertyFilter][$value->id]) &&
                                    !empty($peropertyValue[$peropertyFilter][$value->id])
                                ){
                                    $checked = true;
                                }
                            }

                            ?>

                            <div >
                                <label for="<?= 'property_id_' . $value->id ?>" class="checkboxC">
                                    <?= $value->value ?>
                                    <?= Html::activeCheckbox($searchModel, 'property_id['.$peropertyFilter.']['.$value->id.']', [
                                                'id' => 'property_id_' . $value->id,
                                                'value' => $value->id,
                                                'label' => false,
                                                'checked' => $checked]) ?>

                                    <span class="checkmark"></span>
                                </label>
                            </div>
                        <?php } ?>

                    </div>
                </div>
            </div>
            <?php
        }
        ?>
        <?php
        /*
        <div class="box">
            <div class="box-header">
                <div class="box-toggle" data-toggle="collapse" href="#collapseExample2" role="button"
                     aria-expanded="true" aria-controls="collapseExample2">
                    برند
                    <i class="now-ui-icons arrows-1_minimal-down"></i>
                </div>
            </div>
            <div class="box-content">
                <div class="collapse show" id="collapseExample2">
                    <div class="ui-input ui-input--quick-search">
                        <input type="text" class="ui-input-field ui-input-field--cleanable listFilter"
                               data-dataset="#ddddd"
                               placeholder="نام برند مورد نظر را بنویسید…">
                        <span class="ui-input-cleaner"></span>
                    </div>
                    <div class="filter-option" id="ddddd">
                        <div class="checkbox">
                            <input id="checkbox8" type="checkbox">
                            <label for="checkbox8">
                                ریمکس
                            </label>
                        </div>
                        <div class="checkbox">
                            <input id="checkbox9" type="checkbox">
                            <label for="checkbox9">
                                باسئوس
                            </label>
                        </div>
                        <div class="checkbox">
                            <input id="checkbox10" type="checkbox">
                            <label for="checkbox10">
                                اپل
                            </label>
                        </div>
                        <div class="checkbox">
                            <input id="checkbox11" type="checkbox">
                            <label for="checkbox11">
                                نیلکین
                            </label>
                        </div>
                        <div class="checkbox">
                            <input id="checkbox12" type="checkbox">
                            <label for="checkbox12">
                                راک
                            </label>
                        </div>
                        <div class="checkbox">
                            <input id="checkbox13" type="checkbox">
                            <label for="checkbox13">
                                توتو
                            </label>
                        </div>
                        <div class="checkbox">
                            <input id="checkbox14" type="checkbox">
                            <label for="checkbox14">
                                فراری
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        */ ?>

        <?php /*
        <div class="box">
            <div class="box-content">
                <?= \yii\bootstrap\Html::activeCheckbox($searchModel, 'exist', ['value' => '1', 'class' => 'bootstrap-switch', 'label' => false]) ?>
                <label for="">فقط کالاهای موجود</label>
            </div>
        </div>
        */?>
        <button class="filterAcc"> بستن</button>
    </div>

<?php
$js=<<<JS

 $('.checkboxC :checkbox').change(function() {
     $(this).parents('form').submit();
    });
JS;

$this->registerJs($js);
