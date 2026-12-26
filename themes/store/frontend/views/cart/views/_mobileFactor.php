<?php

use common\components\shop\BascketComponent;

?>
    <div class="carWay2">
    <div class="cartWayBtn">
        <button>ادامه فرآیند خرید</button>
        <button>ادامه فرآیند خرید</button>
    </div>
    <div class="caryWayPrice">
        <h5>مبلغ قابل پرداخت</h5>
        <h6><?=BascketComponent::mustPayAmount()?><span>تومان</span></h6>
    </div>
    </div>
<?php
