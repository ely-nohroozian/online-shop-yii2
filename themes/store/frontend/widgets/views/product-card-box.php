<div class="row">
    <?php
    if (!empty($items)) {
        foreach ($items as $item) { ?>
            <div class="col-lg-2 col-md-3 col-sm-6 col-6">
                <div class="relProduct">
                    <div data-link="<?= \yii\helpers\Url::to(['product/view', 'id' => $item->getId()]) ?>" class="productimage alloverLink">
                        <img src="<?= $item->getDefaultImage(); ?>"/>
                    </div>
                    <h5>اسم محصول شما در اینجا</h5>
                    <span class="productPrice"><?= $item->price ?></span><span class="priceTag">تومان</span>
                    <a href="<?= \yii\helpers\Url::to(['product/view', 'id' => $item->getId()]) ?>"><img src="assets/img/Group 26161.png">مشاهده و خرید</a>
                </div>
            </div>
            <?php
        }
    }
    ?>
</div>
