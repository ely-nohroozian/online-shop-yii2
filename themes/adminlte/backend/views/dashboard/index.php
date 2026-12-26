<?php

use common\models\buy\Factor;
use common\models\product\Product;
use common\models\product\ProductComments;
use common\models\User;
use yii\helpers\Url;
use dosamigos\chartjs\ChartJs;

?>
<div class="row">
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-info">
            <div class="inner">
                <h3>
                    <?=Factor::find()->andWhere(['status' => Factor::STATUS_COMPLETED])->count();?>
                </h3>

                <p>تعداد سفارشات</p>
            </div>
            <div class="icon">
                <i class="ion ion-bag"></i>
            </div>
            <a href="<?=Url::to(['factor/index'])?>" class="small-box-footer">اطلاعات بیشتر  <i class="fas fa-arrow-circle-right"></i> </a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?=Product::find()->count()?>
<!--                    <sup style="font-size: 20px">%</sup>-->
                </h3>
                <p>تعداد محصولات</p>
            </div>
            <div class="icon">
                <i class="ion ion-stats-bars"></i>
            </div>
            <a href="<?=Url::to(['product/index'])?>" class="small-box-footer">اطلاعات بیشتر  <i class="fas fa-arrow-circle-right"></i> </a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?=User::find()->count()?></h3>

                <p>تعداد کاربران</p>
            </div>
            <div class="icon">
                <i class="ion ion-person-add"></i>
            </div>
            <a href="<?=Url::to(['user/index'])?>" class="small-box-footer">اطلاعات بیشتر  <i class="fas fa-arrow-circle-right"></i> </a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-danger">
            <div class="inner">
                <h3><?=ProductComments::find()->andWhere(['active' => ProductComments::STATUS_ACTIVATE])->count()?></h3>
                <p>نظرات کاربران</p>
            </div>
            <div class="icon">
                <i class="ion ion-pie-graph"></i>
            </div>
            <a href="<?=Url::to(['comment/index'])?>" class="small-box-footer">اطلاعات بیشتر  <i class="fas fa-arrow-circle-right"></i> </a>
        </div>
    </div>
    <!-- ./col -->
</div>

<div class="row">
    <div class="col-lg-12">
        <!-- solid sales graph -->
        <div class="card">
            <div class="card-header">
                آمار سفارشات 30 روز اخیر
            </div>
            <div class="card-body">
                <?=$this->render('_chart', ['day' => 30]);?>
            </div>
        </div>
        <!-- /.card -->
    </div>
</div>