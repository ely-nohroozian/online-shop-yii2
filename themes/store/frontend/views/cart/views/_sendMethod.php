<?php
use common\models\buy\Factor;
?>
<div class="addressSection">
    <div class="address addressActive">
        <div class="addressCheck">
            <i class="fa fa-check"></i>
        </div>
        <div class="addressContent">
            <input style="display: none" type="radio"  value="<?=Factor::PAYMENT_TYPE_ONLINE ?>"  name="payment_type" checked="checked" selected="selected">
            <h5>پرداخت آنلاین</h5>
            <h6></h6>
        </div>
    </div>
</div>
<div class="addressSection" style="display: none">
    <div class="address">
        <div class="addressCheck">
            <i class="fa fa-check"></i>

        </div>
        <div class="addressContent">
            <h5>ارسال فوری</h5>
            <h6>هزینه ارسال 20.000</h6>
        </div>
    </div>
</div>

<?=$this->render('__selectorjs')?>