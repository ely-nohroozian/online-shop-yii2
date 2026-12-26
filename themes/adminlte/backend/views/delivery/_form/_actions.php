<?php
use \yii\helpers\Url;
?>
<div class="row">
    <div class="col-12">
        <a target="_blank" href="<?=Url::to(['factor/factor', 'id' => $model->factor_id])?>" class="btn btn-block btn-secondary text-white">نمایش فاکتور</a>
        <a target="_blank" href="<?=Url::to(['factor/factor', 'id' => $model->factor_id, 'download' => true])?>" class="btn btn-block btn-secondary text-white">دریافت فاکتور</a>
        <a target="_blank" href="<?=Url::to(['delivery/address', 'factor_id' => $model->factor_id])?>" class="btn btn-block btn-secondary text-white">برچسب پستی</a>
    </div>
</div>