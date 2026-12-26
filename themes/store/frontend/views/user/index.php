<?php

use \common\components\FileManager as ImageComponent;
use common\models\buy\Cart;
use common\models\buy\Factor;
use common\models\user\UserFavorite;
use \yii\helpers\Url;
use \common\components\shop\ProductComponent;
?>

    <div class="row">
        <div class="col-lg-4 col-md-4 col-sm-4 col-4">
            <div class="panelItem">
                <div class="panelItemR">
                    <h5>عضویت</h5>
                    <span class="greenText"><?= Yii::$app->jdate->date('Y/m/d', Yii::$app->user->getIdentity()->created_at) ?></span>
                    <a href="<?= Url::to(['update-profile']) ?>">برای مشاهده پروفایل کلیک کنید <i
                                class="fa fa-long-arrow-alt-left"></i></a>
                </div>
                <div class="panelitemL">
                    <img src="assets/img/userImage.png"/>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-4 col-4">
            <div class="panelItem">
                <div class="panelItemR">
                    <h5>سفارشات من</h5>
                    <span class="blueText"><?=Factor::find()
                            ->innerJoin(Cart::tableName(), Cart::tableName().'.factor_id = '.Factor::tableName().'.id')
                            ->andWhere(['user_id' => Yii::$app->user->getId()])
                            ->count();?><span>مورد</span></span>
                    <a href="<?=Url::to(['factor/index'])?>">مشاهده همه سفارشات <i class="fa fa-long-arrow-alt-left"></i></a>
                </div>
                <div class="panelitemL">
                    <img src="assets/img/BagImage.png"/>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-4 col-4">
            <div class="panelItem">
                <div class="panelItemR">
                    <h5>علاقه منده های من</h5>
                    <span class="redText"><?=UserFavorite::find()->andWhere(['user_id' => Yii::$app->user->getId()])->count()?><span>مورد</span></span>
                    <a href="<?=Url::to(['user/fav-list'])?>">مشاهده همه موارد <i class="fa fa-long-arrow-alt-left"></i></a>
                </div>
                <div class="panelitemL">
                    <img src="assets/img/HeartIcon.png"/>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-12">
            <div class="lastFav">
                <div class="lastFavHeader">
                    <h5>لیست آخرین علاقه مندی ها</h5>
                    <a href="#"><span>مشاهده همه<i class="fa fa-long-arrow-alt-left"></i></span></a>
                </div>
                <?php if (!empty($userFavorites)) { ?>
                    <?php foreach ($userFavorites as $fav) { ?>
                        <?php
                        $product = new ProductComponent($fav->product);
                        $price = $product->getPrice();
                        ?>
                        <div class="lastFavItem">
                            <i class="fa fa-ellipsis-v"></i>
                            <img src="<?=$product->getImage()?>"/>
                            <div>
                                <h5><?=$product->title;?></h5>

                                <h6><span class="LastPrice"><?=$price[0]['price']?></span><span>تومان</span></h6>
                                <?php
                                if($price[0]['final_price'] != $price[0]['price']){
                                    ?>
                                    <div class="offerCount"><?=$price[0]['off_percent']?>% تخفیف</div>
                                    <h6 class="offerPrice"><?=$price[0]['final_price']?> <span>تومان</span></h6>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>

                    <?php } ?>
                <?php }else{
                    ?>
                    <div class="lastFavItem" style="
    background: #f0f0f0;
    border: 1px dashed #dcdbdb;
">
                        <div style="font-size: 13px;  ">
                            هنوز محصولی انتخاب نشده ....
                        </div>
                    </div>
                <?php
                } ?>


            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12">
            <div class="editProfile">
                <div class="editProfileImg">
                    <img class="img-thumbnail rounded" src="<?=Yii::$app->user->getIdentity()->avatarImage??"assets/img/65-658471_happy-man-happy-man-face-png.png";?>">
                    <img class="d-none">
                </div>
                <h5><?= $user->name . ' ' . $user->family ?></h5>
                <h5><?= $user->username ?></h5>
                <a href="<?= Url::to(['update-profile']) ?>">ویرایش اطلاعات شخصی</a>
            </div>
        </div>
    </div>

