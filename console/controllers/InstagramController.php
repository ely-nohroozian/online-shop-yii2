<?php

namespace console\controllers;

use common\components\instagram\Scraper;
use common\components\instagram\Utility;
use common\models\instagram\import\Schedule;
use common\models\product\Product;
use igogo5yo\uploadfromurl\UploadFromUrl;
use Yii;
use yii\console\Controller;
use yii\helpers\Console;


class InstagramController extends Controller
{

    public function actionImport()
    {
        $scheduls = Schedule::find()->andWhere(['status' => Schedule::STATUS_ACTIVATE])->all();
        $insta = new Scraper();

        foreach ($scheduls as $sch) {

            $media_id = $sch->media_id;
            var_dump($media_id);
            $media = $insta->getMediaById($media_id);

            if ($media != false) {
                $name = preg_split('#\r?\n#', $media['caption'], 0)[0];
                $name = Utility::removeEmoji($name);


                $product = new Product();
                $product->status = Product::STATUS_INACTIVE;
                $product->name = $name;
                $product->description = $media['caption'];
                $product->shop_id = $sch->shop_id;

                foreach ($media['images'] as $img) {
                    $file = UploadFromUrl::initWithUrl($img['h']);
                    $file->saveAs($path);
                }

            }


        }
    }
}


