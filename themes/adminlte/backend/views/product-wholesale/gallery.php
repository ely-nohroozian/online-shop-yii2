<?php
$items = $model->wholesaleProducts;

//echo dosamigos\gallery\Gallery::widget(['items' => $items]);
?>
<ul class="row">
<?php
foreach ($items as $item){
    if($item->product){
?>
    <li class="col-md-3">
        <a target="_blank">
                  <?=$item->product->name ?> (<?=$item->quantity?>)
        </a>
    </li>
    <?php
    }
}
?>
</ul>
<!--<style>-->
<!--    .gallery-item img {max-width: 24%}-->
<!--</style>-->