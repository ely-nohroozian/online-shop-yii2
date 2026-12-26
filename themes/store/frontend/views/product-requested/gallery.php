<?php
$collection = $model->collection;
$gallery = \common\components\FileManager::getFiles($model);
$items = [];
if (!empty($gallery)) {
       foreach ($gallery as $gl) {
            $items[] = [
                'url' => $gl,
                'src' => $gl,
                'options' => [
                    'title' => 'محصول درخواستی',

                ]
            ];
        }

}

//echo dosamigos\gallery\Gallery::widget(['items' => $items]);
?>
<div class="row">
<?php
foreach ($items as $item){
?><div class="col-md-3"><a target="_blank" href="<?=$item['url'];?>"><img class=" rounded  img-thumbnail" src="<?=$item['src'];?>"></a></div><?php
}
?>
</div>
<!--<style>-->
<!--    .gallery-item img {max-width: 24%}-->
<!--</style>-->