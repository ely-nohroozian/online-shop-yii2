<?php
use \common\components\FileManager;
use common\components\shop\ProductComponent;
$product = new ProductComponent($model);
$price = $product->getPrice();
$defaultPrice = current($price);

?>
<div class="recentView alloverLink" data-link="<?= \yii\helpers\Url::to(['product/view', 'id' => $model->id]) ?>">
    <?php
    if(isset($defaultPrice['off_percent']) && $defaultPrice['off_percent']  > 0 ){
        echo '<div class="offer">'.$defaultPrice['off_percent'].'% تخفیف</div>';
    }
    ?>
    <div class="recentImg">
        <img src="<?=$product->getImage()?>">
        <?php
        /*
        <div class="recentMeta">
            <a href="<?= \yii\helpers\Url::to(['product/view', 'id' => $model->id]) ?>"><span><img src="assets/img/Group 26165.png">افزودن به سبد خرید</span></a>
            <i class="far fa-heart"></i>
        </div>
        */
        ?>
    </div>
    <a class="toproductlink" href="<?= \yii\helpers\Url::to(['product/view', 'id' => $model->id]) ?>"><h5><?=$product->name?></h5></a>
    <div class="rates">
        <img src="assets/img/Group 26157.png"><img src="assets/img/Group 26157.png"><img src="assets/img/1828961.png"><img src="assets/img/1828961.png"><img src="assets/img/1828961.png">
    </div>
    <div>
    <?php
    if((int) $defaultPrice['stock'] > 0){
        if($defaultPrice['final_price'] == $defaultPrice['price']){
            echo '<span><b>'.number_format($defaultPrice['final_price']).'</b> تومان</span>';
        }else{
            echo '<span><b>'.number_format($defaultPrice['final_price']).'</b> تومان</span>';
            echo '<span><strike>'.number_format($defaultPrice['price']).'</strike></span>';

        }
    }else{
        echo 'موجود نیست ';
    }
    ?>
    </div>

</div>
