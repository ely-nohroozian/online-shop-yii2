<?php

use yii\helpers\Url;
use yii\helpers\Html;
use themes\adminlte\template\Html as TemplateHTML;
use yii\widgets\ActiveForm;
use common\models\buy\Factor;
use \yii\widgets\ListView;
use \yii\data\ActiveDataProvider;
/* @var $this yii\web\View */
/* @var $model common\models\buy\Factor */

$this->title = Yii::t('app', 'Update Factor: {name}', [
    'name' => $model->id,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Factors'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');

if($model->delivery){
    $address = $model->delivery->address;
}else{
    $address = null;
}

?>



<div class="orderDetail">
    <div class="orderDetails">
        <div class="orderDetailsHeader <?=(($model->status ==Factor::STATUS_COMPLETED)?"success":"hold")?>">
            <h5>کد سفارش من</h5>
            <h5>#<?=$model->id?></h5>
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
        <div class="orderDetailsBody">
            <div class="orderDetailsItem">
                <div class="col-6">
                    <h5>تاریخ سفارش: <b><?= Yii::$app->jdate->date("Y/m/d", $model->created_at) ?></b></h5>
                </div>
                <div class="col-6">
                    <h5>وضعیت مالی : <b><?= $model->getStatuses()[$model->status] ?></b></h5>
                </div>
            </div>
            <div class="orderDetailsItem">
                <div class="col-6">
                    <h5>تعداد محصول: <b><?= $model->getCarts()->count();?></b></h5>
                </div>
                <div class="col-6">
                    <h5>نام تحویل گیرنده : <b> <?=($address?$address->receiver:"")?></b></h5>
                </div>
            </div>

            <div class="orderDetailsItem">
                <div class="col-12">
                    <h5>آدرس: <b><?=($address?$address->address:"")?></b></h5>
                </div>

            </div>
            <div class="orderDetailsItem sumDetail">
                <h5>جمع کل فاکتور: <?=number_format($model->price)?> تومان</h5>
                <?=(($model->status == Factor::STATUS_COMPLETED)?"<span> <i class=\"fas fa-check\"></i> تسویه شد</span>":"<a href='".Url::to(['payment/go' ,'id' => $model->id])."'><span>پرداحت آنلاین</span></a>")?>
                <?php
                if($model->status == Factor::STATUS_COMPLETED){
                    ?>


                    <a href="<?=Url::to(['factor', 'id' => $model->id, 'download' => true])?>"><span>
                        <i class="fas fa-file-alt"></i>
                            دریافت فاکتور
                        </span></a>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
    <div class="orderList">
        <div class="lastFav">
            <div class="lastFavHeader">
                <h5>لیست خرید من</h5>
            </div>
            <?= ListView::widget([
                'dataProvider' => new ActiveDataProvider(['query' => $model->getCarts()]),
                'itemView' => '_product',
                'options' => [
                    'tag' => 'div',
                    'class' => 'row',
                    'id' => 'list-wrapper',
                ],
                'itemOptions' => [
                    'tag' => false,
                ],
                'layout' => "{items}\n{pager}",

            ]); ?>

        </div>
    </div>
</div>


