<?php

use yii\bootstrap4\Html;
use themes\store\components\ActiveForm;

$form = ActiveForm::begin([
    'method' => 'post'
]);
?>
    <div class="modal" id="filterModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">مدیریت فیلتر ها</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="filter-option">
                        <?php
                        if ($model) {

                            foreach ($model as $property) {
                                $checked = empty($property['id']) ? false : true;
                                ?>
                                <div class="checkbox">
                                    <?= Html::checkbox('filter[' . $property['property_id'] . ']', $checked, ['id' => 'filter_cat_' . $property['property_id'], 'value' => $property['property_id']]) ?>
                                    <label for="<?= 'filter_cat_' . $property['property_id'] ?>">
                                        <?= $property['name'] ?>
                                    </label>
                                </div>
                            <?php }
                        }
                        ?>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary">ذخیره</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">انصراف</button>
                </div>
            </div>
        </div>
    </div>

<?php
ActiveForm::end();