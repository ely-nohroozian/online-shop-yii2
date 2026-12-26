<?php

use \yii\bootstrap\Html;

?>
<?= Html::activeHiddenInput($searchModel, 'sort', ['label' => false]); ?>
<div class="filterManager" data-formid="<?= $form->getId() ?>">

    <div class="box">
        <div class="box-header">جستجو در نتایج:</div>
        <div class="box-content">
            <div class="ui-input ui-input--quick-search">
                <?= \yii\bootstrap\Html::activeTextInput($searchModel, 'name', ['class' => 'ui-input-field ui-input-field--cleanable', 'placeholder' => 'نام محصول مورد نظر را بنویسید…']); ?>
                <span class="ui-input-cleaner"></span>
            </div>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <div class="box-toggle" data-toggle="collapse" href="#collapseExample1" role="button"
                 aria-expanded="true" aria-controls="collapseExample1">
                دسته بندی نتایج
                <i class="now-ui-icons arrows-1_minimal-down"></i>
            </div>
        </div>
        <div class="box-content">
            <div class="collapse show" id="collapseExample1">
                <div class="ui-input ui-input--quick-search">
                    <input type="text" class="ui-input-field ui-input-field--cleanable"
                           placeholder="نام دسته بندی مورد نظر را بنویسید…">
                    <span class="ui-input-cleaner"></span>
                </div>
                <div class="filter-option">
                    <?php
                    $category = Yii::$app->shop->getShopCategory();
                    foreach ($category as $cat) {
                        $checked = (is_array($searchModel->category_id) && in_array($cat->id, $searchModel->category_id)) ? true : false;

                        ?>

                        <div class="checkbox">
                            <?= Html::activeCheckbox($searchModel, 'category_id[]', ['id' => 'filter_cat_' . $cat->id, 'value' => $cat->id, 'label' => false, 'checked' => $checked]) ?>
                            <label for="<?= 'filter_cat_' . $cat->id ?>">
                                <?= $cat->name ?>
                            </label>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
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


</div>

