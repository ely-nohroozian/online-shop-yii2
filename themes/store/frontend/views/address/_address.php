<?php
use \yii\helpers\Url;
?>
<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="orderItem">
        <div class="orderItemHeader">
            <div class="orderItemHeaderR">
                <h5><?= $model->title ?></h5>
            </div>
            <div class="orderItemHeaderL">
                <a href="<?=Url::to(['update', 'id' => $model->id])?>">مشاهده جزئیات <i class="fa fa-chevron-left"></i></a>
            </div>
        </div>
        <div class="orderItemBody">
            <div class="orderItemBodyR">
                <div>
                    <div class="orderItemCl">
                        <span class="description"><?= $model->city->province->name ?>، </span>
                        <span class="description"><?= $model->city->name ?>، </span>
                        <span class="description"><?= $model->address ?></span>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="orderItemCl">
                                <span class="description">تحویل گیرنده : </span>
                                <span class="description"><?= $model->receiver ?></span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="orderItemCl">
                                <span class="description">تلفن تماس : </span>
                                <span class="description"><?= $model->phone ?></span>
                            </div>
                        </div><div class="col-12">
                            <div class="orderItemCl">
                                <span class="description">کد پستی : </span>
                                <span class="description"><?= $model->postalcode ?></span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
<!--            <div class="orderItemBodyL">-->
<!--                <div class="orderStatus checked">-->
<!--                    <i class="fa fa-check-circle"></i>-->
<!--                    <span>تحویل شده</span>-->
<!--                </div>-->
<!--            </div>-->
        </div>
    </div>
</div>


