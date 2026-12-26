<?php
use common\components\shop\BascketComponent;
?>
<div class="cartItem pricesTotal" id="factorElement">
    <div class="cartItemR">
        <div class="prices">
            <h5>جمع خرید</h5>
            <h5  id="factor_price"><?=number_format(BascketComponent::totalAmoutWithoutDiscount())?><span>تومان</span></h5>
        </div>
        <div class="prices offerPrices">
            <h5>جمع تخفیف</h5>
            <h5 id="factor_discount"><?=number_format(BascketComponent::totalDiscount())?> <span>تومان</span></h5>
        </div>
        <div class="prices offerPrices chargeable_section" style="<?=(BascketComponent::getChargableAmount()>0)?"":"display: none" ?>">
            <h5><a title="این مبلغ در خرید های بعدی به عنوان تخفیف محاسبه می گردد">شارژ کیف پول</a></h5>
            <h5 id="factor_chargeable"><?=number_format(BascketComponent::getChargableAmount())?><a title="این مبلغ در خرید های بعدی به عنوان تخفیف محاسبه می گردد"> <span>تومان</span></a></h5>
        </div>

        <div class="prices offerPrices delivery_section" style="display: <?=(BascketComponent::deliveryAmount()>0)?"block":"none" ?>">
            <h5>هزینه ارسال</h5>
            <h5 id="factor_delivery"><?=number_format(BascketComponent::deliveryAmount())?> <span>تومان</span></h5>
        </div>
    </div>
    <div class="cartItemL">
        <div class="pricesTotl">
            <h5>جمع کل فاکتور: </h5>
            <h6 id="factor_total"><?=number_format(BascketComponent::mustPayAmount())?> <span>تومان</span></h6>
        </div>
        <button>ادامه سفارش <i class="fa fa-chevron-left"></i></button>
    </div>

</div>

<?php
$js=<<<js
class Factor {
  constructor(element) {
    this.factorHtml = element;
  }
  // Getter
  setAmoutn() {
    return this.calcArea();
  }
  // Method
  calcArea() {
    return this.height * this.width;
  }
}
js;
