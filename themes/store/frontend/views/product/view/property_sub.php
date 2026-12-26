<?php
/**
 * @var $model \common\models\product\Product
 */
?>
<div class="metaTab" data-id="2">
    <h1>اطلاعات <?=$parentTitle?></h1>
    <div class="titlestyles2">
        <div class="style3"></div>
        <div class="style4"></div>
    </div>

    <ul class="params-list">
        <?php
        if (!empty($assignedProperty)) {
            foreach ($assignedProperty as $propertyName => $items) {
                ?>

                    <div class="row block">
                        <div class="col-md-2 ">
                            <span class="key "><?= $propertyName ?></span>
                        </div>
                        <div class="col-md-9 ">
                                <span class="value ">
                                    <?= implode(", ", $items) ?>
                                </span>
                        </div>
                    </div>

                <?php
            }
        }
        ?>
    </ul>
</div>
