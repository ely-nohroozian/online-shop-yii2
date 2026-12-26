<?php
$steps = [
    1 => 'سبد خرید',
    2 => 'انتخاب آدرس',
    3 => 'روش ارسال',
    4 => 'پرداخت',
];
?>
<div class="cartWay">
    <img src="assets/img/logo1.png"/>
    <h5>مراحل خرید</h5>
    <ul>
        <?php
        foreach ($steps as $i => $stepName){
            ?>
            <li <?=($i==$currentStep)?' class="cartActive" ':"";?> <?=($i < $currentStep)?' class="cartChecked" ':"";?> ><span><?=($i < $currentStep?'<i class="fa fa-check"></i>':$i)?></span><?=$stepName?></li>
            <?php
        }
        ?>

    </ul>
</div>
