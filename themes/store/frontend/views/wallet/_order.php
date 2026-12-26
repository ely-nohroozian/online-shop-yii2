<?php

/**
 * @var $model \common\models\user\UserWalletLog
 */
use \common\models\user\UserWalletLog;

?>
<div class="col-lg-12 col-md-6 col-sm-12">
    <div class="orderItem">
        <div class="orderItemHeader">
            <div class="orderItemHeaderR">
                <div class="d-flex flex-row-reverse bd-highlight">
                    <div class="p-2 flex-fill bd-highlight">
                        <h5>شناسه پیگیری: #<?= $model->id ?></h5>
                    </div>
                    <div class="p-2 flex-fill bd-highlight">
                        <h5>تاریخ سفارش: <?= Yii::$app->jdate->date("Y/m/d", $model->created_at) ?></h5>
                    </div>
                    <div class="p-2 flex-fill bd-highlight">
                        <h5>مبلغ : <?= number_format($model->amount) ?> تومان</h5>
                    </div>
                </div>

            </div>
            <div class="orderItemHeaderL">
                <?php
                switch ($model->type) {
                    default:
                    case UserWalletLog::TYPE_INCREASE:
                        ?>
                        <div class="orderStatus checked">
                            <i class="fa fa-arrow-up"></i>
                            <span>افزایش اعتبار</span>
                        </div>
                        <?php
                        break;
                    case UserWalletLog::TYPE_DECREASE:
                        ?>
                        <div class="orderStatus canceled">
                            <i class="fa fa-arrow-down"></i>
                            <span>کاهش اعتبار</span>
                        </div>
                        <?php
                        break;
                }
                ?>

            </div>
        </div>
    </div>
</div>