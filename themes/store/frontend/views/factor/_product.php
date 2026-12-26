<?php
use \common\components\shop\ProductComponent;

$product = new ProductComponent($model->product);
?>
<div class="lastFavItem">
    <div class="listNumber">
        <h1><?=$model->count?></h1>
        <h2>عدد</h2>
    </div>
    <img src="<?=$product->getImage()?>">
    <div>
        <?php
        $price = $product->getPrice();
        ?>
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