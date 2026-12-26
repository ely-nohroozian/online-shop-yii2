<?php

use common\components\shop\ProductComponent;

$productSliderID = $id;
/**
 * @var $item \common\models\product\Product
 */
?>

    <div id="<?=$productSliderID?>" class="owl-carousel owl-theme">
        <?php
        if (!empty($items)) {
            foreach ($items as $item) {
                $product = new ProductComponent($item);
                $price = $product->getPrice();
                $defaultPrice = current($price);

                ?>
                <div class="item">
                    <div class="product">
                        <?php
                        if(isset($defaultPrice['off_percent']) && $defaultPrice['off_percent']  > 0 ){
                            echo '<div class="offer">'.$defaultPrice['off_percent'].'% تخفیف</div>';
                        }elseif($product->isChargable()){
                            echo '<div class="offer chargable">'.$product->chargeable->charge_percent.'% شارژ کیف پول</div>';
                        }
                        ?>
                        <div data-link="<?= \yii\helpers\Url::to(['product/view', 'id' => $product->id]) ?>" class="productimage alloverLink">
                            <img src="<?= $product->getImage(); ?>"/>
                        </div>
                        <h5><?= $product->name ?></h5>

                        <?php
                        if((int) $defaultPrice['stock'] > 0){
                            if($defaultPrice['final_price'] == $defaultPrice['price']){
                                echo '<div class="text-end">';
                                echo '<span class="productPrice">'.number_format($defaultPrice['final_price']).'</span> <span class="priceTag">تومان</span>';
                                echo '</div>';
                            }else{
                                echo '<div class="text-end">';
                                echo '<span class="productPrice">'.number_format($defaultPrice['final_price']).'</span>';
                                echo '<span><strike class="old-price">'.number_format($defaultPrice['price']).'</strike></span>';
                                echo ' <span class="priceTag">تومان</span>';
                                echo '</div>';
                            }
                        }else{
                            echo '<span class="no-stock"> عدم موجودی </span>';
                        }
                        ?>
                        <a href="<?= \yii\helpers\Url::to(['product/view', 'id' => $product->id]) ?>"><img src="assets/img/Group 26161.png"/>مشاهده و خرید</a>
                    </div>
                </div>
                <?php
            }
            ?>
            <div class="item">
                <div class="product showmore">
                    <img src="assets/img/Group 26150.png">
                    <h5>بیش از <b>100</b>محصول</h5>
                    <a href="#">مشاهده همه <img src="assets/img/Group 26164.png"></a>

                </div>
            </div>

            <?php
        }
        ?>
    </div>

<?php

$js =<<<JS
$("#$productSliderID").owlCarousel({
                nav: true,
                dots: false,
                rtl: true,
                responsive: {
                    0: {
                        items: 1,
                        nav: false,
                        dots: true,
                    },
                    500: {
                        items: 2,
                        nav: false,
                        dots: true,
                    },
                    900: {
                        items: 3
                    },
                    1000: {
                        items: 4
                    }
                }
            });
JS;

$this->registerJs($js);