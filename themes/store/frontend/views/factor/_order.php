<?php

use \common\models\buy\Factor;

?>
<div class="col-lg-6 col-md-6 col-sm-12">
    <div class="orderItem">
        <div class="orderItemHeader">
            <div class="orderItemHeaderR">
                <h5>مبلغ کل: <?= $model->price ?> تومان</h5>
                <h5>فاکتور: #<?= $model->id ?></h5>
            </div>
            <div class="orderItemHeaderL">
                <a href="<?= \yii\helpers\Url::to(['view', 'id' => $model->id]) ?>">مشاهده جزئیات <i
                            class="fa fa-chevron-left"></i></a>
            </div>
        </div>
        <div class="orderItemBody">
            <div class="orderItemBodyR">
                <div class="orderItemCl">
                    <h5>وضعیت مالی:</h5>
                    <h5><?= $model->getStatuses()[$model->status] ?></h5>
                </div>
                <div class="orderItemCl">
                    <h5>تاریخ سفارش:</h5>
                    <h5><?= Yii::$app->jdate->date("Y/m/d", $model->created_at) ?></h5>
                </div>
            </div>
            <div class="orderItemBodyL">
                <?php
                switch ($model->status) {
                    default:
                    case Factor::STATUS_PENDING:
                        ?>
                        <div class="orderStatus inprogress">
                            <i class="fa fa-sync-alt"></i>
                            <span>در حال پردازش</span>
                        </div>
                        <?php
                        break;
                    case Factor::STATUS_COMPLETED:
                        ?>
                        <div class="orderStatus checked">
                            <i class="fa fa-check-circle"></i>
                            <span>پرداخت شده</span>
                        </div>
                        <?php
                        break;
                    case Factor::STATUS_CANCELLED:
                        ?>
                        <div class="orderStatus canceled">
                            <i class="fa fa-times-circle"></i>
                            <span>لغو شده</span>
                        </div>
                        <?php
                        break;
                }
                ?>
            </div>
        </div>
    </div>
</div>