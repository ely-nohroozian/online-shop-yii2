<?php
use \common\components\FileManager;
use \yii\helpers\Url;
?>
<div class="col-md-12 col-sm-12">
    <div class="profile-recent-fav-row">
        
        <a href="<?= Url::to(['product/view', 'id' => $model->id]) ?>" class="profile-recent-fav-col profile-recent-fav-col-thumb">
            <img class="rounded" src="<?= $model->defaultImage ?>"></a>
        <div class="profile-recent-fav-col profile-recent-fav-col-title">
            <a href="<?= Url::to(['product/view', 'id' => $model->id]) ?>">
                <h4 class="profile-recent-fav-name">
                    <?= $model->name ?>
                </h4>
            </a>
            <div class="profile-recent-fav-price"><?= number_format($model->price) ?>  تومان</div>
        </div>
        <div class="profile-recent-fav-col profile-recent-fav-col-actions">
            <a data-method="post" data-confirm="آیا از حذف محصول اطمینان دارید ؟" href="<?=Url::to(['delete', 'id' => $model->id])?>"><button type="button" class="btn-action btn-action-remove">
                <i class="fa fa-trash"></i>
            </button>
            </a>
            <a  href="<?=Url::to(['update', 'id' => $model->id])?>"><button type="button" href="<?= Url::to(['product/view', 'id' => $model->id]) ?>" class="btn-action btn-action-remove">
                <i class="fa fa-pencil"></i>
            </button>
            </a>
        </div>
    </div>
</div>
