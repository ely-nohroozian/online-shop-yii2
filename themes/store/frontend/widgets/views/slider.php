<?php
$sliderId = "mainSlider";
if (!empty($items)) { ?>
    <div id="<?= $sliderId ?>" class="owl-carousel owl-theme">
        <?php foreach ($items as $key => $value) { ?>

            <div class="item">
                <img src="<?= $value->getImageUrl($value['id']) ?>"/>
                <!--            <div class="sliderDesc">-->
                <!--                <h5>محلی برای اسلایدر</h5>-->
                <!--                <h6>توضیحات اسلایدر</h6>-->
                <!--            </div>-->
            </div>
        <?php } ?>

    </div>

    <?php

    $js = <<<JS
 $("#{$sliderId}").owlCarousel({
            items: 1,
            loop: true,
            autoplay: true,
            autoplayTimeout: 3000
        });
    
JS;
    $this->registerJs($js);

}