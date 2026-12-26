<?php

use \yii\helpers\Url;

?>
<div class="col-lg-12 col-md-12 col-sm-12">
    <a href="<?=Url::to(['create']);?>"><div class="add-box">
        <i class="fas fa-plus"></i>
        افزودن آدرس جدید
    </div>
    </a>
</div>
</div>


<style>
    .add-box {
        cursor: pointer;
        margin-top: 20px;
        padding: 32px;
        text-align: center;
        background: #efefef;
        border: dashed 1px #b7b7b7;
        color:#666;س
    }

    .add-box:hover {
        background: #ebebeb;
    }

</style>