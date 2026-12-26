<?php
use \yii\helpers\Url;
?>
<div class="row">
    <div class="col-12">
        <a href="<?=Url::to(['factor', 'id' => $model->id])?>" class="btn btn-block btn-secondary text-white">نمایش فاکتور</a>
        <a href="<?=Url::to(['factor', 'id' => $model->id, 'download' => true])?>" class="btn btn-block btn-secondary text-white">دریافت فاکتور</a>
        <a class="btn btn-block btn-secondary text-white">برچسب پستی</a>
        <a class="btn btn-block btn-secondary text-white">ارسال فاکتور به مشتری</a>

    </div>
</div>