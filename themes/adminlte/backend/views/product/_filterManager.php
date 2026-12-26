<?php

use \yii\bootstrap\Html;

?>

    <div class="box add">
        <div>
            <?php
            $fmg = new \common\components\shop\FilterManager();
            $fmg->getProperties();
            ?>
            <a><i class="fa fa-plus" aria-hidden="true"></i></a>
        </div>
    </div>

<?=\Yii::$app->runAction('filter-manager/list'); ?>


<?php
$filtersUrl = \yii\helpers\Url::to(['filter-manager/list']);
$js = <<<JS
$('.add').click(function() {
    $('#filterModal').modal({show:true})
//   BootstrapDialog.show({
//        message: $('<div></div>').load('$filtersUrl')
//    });
})
JS;

$this->registerJs($js);