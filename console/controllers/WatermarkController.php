<?php

namespace console\controllers;

use common\components\FileManager;
use common\components\instagram\Scraper;
use common\components\instagram\Utility;
use common\models\general\File;
use common\models\instagram\import\Schedule;
use common\models\product\Product;
use common\settings\shop\Product as ProductSetting;
use igogo5yo\uploadfromurl\UploadFromUrl;
use Intervention\Image\ImageManager;
use Intervention\Image\ImageManagerStatic;
use Yii;
use yii\console\Controller;
use yii\helpers\Console;


class WatermarkController extends Controller
{

    public function actionRewatermark()
    {
        $watermark = ProductSetting::getConfig('watermark');
        $watermark_opacity = ProductSetting::getConfig('watermark_opacity');
        $watermark_opacity = empty(!$watermark_opacity) ? $watermark_opacity : 50;
        $watermark_position = ProductSetting::getConfig('watermark_position');
        $watermarkImage = FileManager::getFilePath($watermark);

        $products = Product::find()->all();
        foreach ($products as $product) {

            if (!empty($watermark)) {
                if (!empty($watermarkImage)) {
                    foreach ($product->getGallery() as $image) {
                        $photo = $image->id;
                        $fileModel = File::findOne($photo);
                        $imageFile = FileManager::getFilePath($fileModel);
                        if (file_exists($imageFile)) {
                            $overlay = ImageManagerStatic::make($watermarkImage)->opacity($watermark_opacity);

                            $img = ImageManagerStatic::make($imageFile);
//                            $img->insert($watermarkImage, !empty($watermark_position) ? $watermark_position : 'center');
                           $img->insert($overlay, !empty($watermark_position) ? $watermark_position : 'center');
                            $watermarkFileName = dirname($imageFile) . DIRECTORY_SEPARATOR . "watermark_" . basename($photo) . "." . pathinfo($imageFile)['extension'];
                            $img->save($watermarkFileName);
                            var_dump($watermarkFileName);
                        }
                    }
                }
            }
        }

    }

}


