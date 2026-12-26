<?php
use common\components\shop\ProductComponent;
use \yii\helpers\Url;
$product = new ProductComponent($model->product);
$price = $product->getPrice();
?>
<div class="lastFavItem">
    <i class="fa fa-ellipsis-v"></i>
    <img src="<?=$product->getImage()?>"/>
    <div>
        <a href="<?=Url::to(['product/view', 'id' => $product->id])?>"><h5><?=$product->name;?></h5></a>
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