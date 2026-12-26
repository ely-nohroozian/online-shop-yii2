<?php

use common\components\shop\ProductComponent;
use \yii\bootstrap\ActiveForm;
use common\components\shop\DiscountComponent;
use \yii\helpers\Url;
use \yii\helpers\Html;
$form = ActiveForm::begin();
foreach ($results as $index => $cart){
    $product = new ProductComponent($cart->product);
    $price = current($product->getPrice());
    ?>
    <div class="cartItem" data-id="<?=$index?>">
        <div class="cartItemR">
            <div class="cartItemImg">
                <img src="<?=$product->getImage()?>">
                <?php
                if($price['off_percent'] >0){
                    echo '<span>'.$price['off_percent'].' تخفیف</span>';
                }
                ?>
            </div>
            <div class="cartItemD">
                <h5><?= Html::a($product->name, Url::to(['product/view', 'id' => $product->id])) ?></h5>
                <div class="cartCount">
                    <i data-id="<?=$index?>" class="fa fa-minus"></i>
                    <i data-id="<?=$index?>" class="fa fa-trash-alt"></i>
                    <?=Html::activeTextInput($cart, 'count['.$product->id.']', [
                        'value' => $cart->count,
                        'data-price' => $price['price'],
                        'data-discount' => $price['final_price'] - $price['price'],
                    ])?>
                    
                    <i data-id="<?=$index?>" class="fa fa-plus"></i>
                </div>
            </div>
        </div>

        <div class="cartItemL">
            <h6><span class="offerPrice"><?=number_format($price['final_price'])?></span><span>تومان</span></h6>
            <?php
            if($price['final_price'] != $price['price']){
            ?>
                 <h6><span class="LastPrice"><?=number_format($price['price'])?></span></h6>
            <?php
            }
            ?>
        </div>
    </div>
    <?php
}
    ?>


<?php
ActiveForm::end();
$JS =<<<JS
    $('.basket_count').change(function() {
        $(this).parents('form:first').submit();
    })
JS;

$this->registerJs($JS);


/*
 * <table class="table">
    <tbody>
    <?php
    foreach ($results as $result) {
        ?>
        <tr class="checkout-item" data-id="<?= $result->id ?>">
            <td>
                <img  width="115"  src="<?= $product->defaultImage ?>"
                      alt="">
                <button class="checkout-btn-remove" data-id="<?= $result->id ?>"></button>
            </td>
            <td>
                <h3 class="checkout-title">
                    <?= \yii\helpers\Html::a($product->name, \yii\helpers\Url::to(['product/view', 'id' => $product_id])) ?>
                </h3>
                <?php
                if (!empty($result->items)) {
                    foreach (json_decode($result->items) as $item) {
                        $property = \common\models\property\ProductPropertyAssign::findOne(['id' => $item]);
                        echo $property->propertyValue->value . ' ';
                    }

                }
                ?>
            </td>
            <td> <?=$form->field($result, 'count['.$product_id.']')->dropDownList(range(0,10), [
                    'class' => 'basket_count',
                    'value' => $result->count,
                ]); ?> عدد</td>
            <td>قیمت واحد <?= number_format( $result->price) ?>  تومان</td>
            <td style="color: red">
                <?php
                $discount = DiscountComponent::checkDiscount($product_id, $result->price, $result->count);

                if ($discount) {
                    ?>
                    تخفیف  <?= number_format($discount) ?>  تومان
                    <?php
                }
                ?>
            </td>
        </tr>
    <?php }
    ?>
    </tbody>
</table>
 */