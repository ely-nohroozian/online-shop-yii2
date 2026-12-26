<?php
use \yii\helpers\Url;

/**
 * @var $model \common\models\buy\Factor
 */
?>
<div class="row">
    <div class="col-12">

        <a href="<?=Url::to(['factor', 'id' => $model->id])?>" class="btn btn-block btn-secondary text-white">نمایش فاکتور</a>
        <a href="<?=Url::to(['factor', 'id' => $model->id, 'download' => true])?>" class="btn btn-block btn-secondary text-white">دریافت فاکتور</a>
        <?php

        if($model->status != $model::STATUS_COMPLETED){
        ?>
            <a href="<?=Url::to(['factor', 'id' => $model->id, 'download' => true])?>" class="btn btn-block btn-success text-white">پرداحت </a>
            <?php
        }
        ?>
    </div>
</div>