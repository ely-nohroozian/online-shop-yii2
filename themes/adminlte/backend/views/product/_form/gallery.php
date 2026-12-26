<?php
use \yii\bootstrap\Html;
use kartik\file\FileInput;
use \yii\helpers\Url;
use \common\components\FileManager;

if (!empty($model->image_id)) {
//    $model->mainimage = $model->image_id;
//    $model->mainnewimage = $model->image_id;
    $dataKey = $model->image_id;
} else {
    $dataKey = 1;
}


$initialPreview = [];
$initialCaption = [];
$deleteUrl = [];
$selections = [];
//$otherActionButtons=[];
$initialPreviewConfig = [];

if (!$model->isNewRecord) {
    $product_id = $model->id;
    if (!is_null($model->collection_id)) {
        $gallery = $model->collection->files;
        foreach ($gallery as $key => $value) {
           $initialPreview[] = Url::to(['file/image', 'section' =>  FileManager::$SECTION_PRODUCT, 'collectionId'=> $model->collection_id, 'fileId' => $value['id']]);
            $initialCaption[] = $model->name;
//            if($model->image_id == $value->id){
//                $otherActionButtons[] ='<button class="set-main main-image" type="button" data-key="'.$value->id.'" ><i class="fa fa-star active-image"></i></button>';
//            }else{
//                $otherActionButtons[] ='<button class="set-main main-image" type="button" data-key="'.$value->id.'" ><i class="fa fa-star"></i></button>';
//
//            }


            $initialPreviewConfig[] = [
                'caption' => $value->name,
                // 'downloadUrl' => $model->getImageUriById($value->id),
                'url' =>  urldecode(\yii\helpers\Url::to(['product/delete-image', 'product_id' => $model->id])),
                'key' => $value->id,
            ];

        }
    }
}
?>
<div class="row">

    <div class="col-md-12">
        <?php

        echo $form->field($model, 'images[]')->widget(FileInput::classname(), ['options' => ['accept' => 'image/jpg,image/jpeg" />',//'image/*',
            'multiple' => 'true',],
            'pluginOptions' => ['previewFileType' => 'image',
                'showUpload' => false,
                'showDrag' => false,
                'initialPreview' => $initialPreview,
                'initialPreviewAsData' => true,
                'overwriteInitial' => false,
                'initialPreviewConfig' => $initialPreviewConfig,
                'mainClass' => 'input-group-lg',
                //'maxImageWidth'=> 1000,
                'maxFileCount' => 10
                // 'maxImageHeight'=> 500,
                //  'maxFileSize'=>2800

            ],]);
        ?>
    </div>


</div>