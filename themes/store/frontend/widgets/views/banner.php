<?php

use \common\components\FileManager;

/**
 * @var $items \common\models\general\Banner[]
 */

if (!empty($items)) {

    $count = count($items);
    $md = ($count > 1) ? 6 : 12;
    $lg = 12 / $count;

    foreach ($items as $banner) {

        if($layout == 'h'){
            echo "<div class='col-lg-{$lg} col-md-{$md} col-sm-12'>";
        }else{
            echo "<div class='col-lg-12'>";
        }
        echo \yii\helpers\Html::a('<img src="' . $banner->getImage() . '" class="img-fluid" alt="'.$banner->title.'">', \yii\helpers\Url::to(['banner/go', 'id' => $banner->id]));
        echo "</div>";
//        foreach ($banner->collection->files as $file) {
//            echo \yii\helpers\Html::a('<img src="' . FileManager::getFileUrl($file) . '">', \yii\helpers\Url::to(['banner/go', 'id' => $banner->id]));
//        }
    }
}

