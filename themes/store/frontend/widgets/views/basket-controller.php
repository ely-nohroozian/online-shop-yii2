<?php
use common\components\shop\BascketComponent;
$carts = BascketComponent::showBascket();
echo "<span class=\"iconMeta\">".count($carts)."</span>";