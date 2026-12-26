<?php

namespace api\v1\controllers;

use common\components\CdnComponent;
use common\components\ReturnStatus;
use common\components\shop\Credit;
use common\models\Category;
use common\models\general\Banner;
use common\models\general\File;
use common\models\general\Slider;
use common\models\general\SliderItems;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\JsExpression;


class SliderController extends MainController
{

    public function actionMain()
    {
        $position = Yii::$app->request->get('position');
        if (empty($position)) {
            $position = Slider::POSITION_MOBILE;
        }
        $data = [];
        $mainSlider = Slider::findOne(['status' => Slider::STATUS_ACTIVATE, 'position' => $position]);
        if (empty($mainSlider)) {
            return ReturnStatus::success();
        }

        $items = SliderItems::findAll(['slider_id' => $mainSlider->id]);
        if (empty($items)) {
            return ReturnStatus::success();
        }

        foreach ($items as $item) {
            $linkStructure = json_decode($item->link, 1);


//            if ($linkStructure['type'] == "product") {
//                $link = Yii::$app->params['url']['main'] . "api/v1/web/index.php/product/" . $linkStructure['id'];
//            } else {
//                $link = Yii::$app->params['url']['main'] . "api/v1/web/index.php/category/" . $linkStructure['id'];
//            }
            if ($linkStructure['type'] == "product") {
                $link =   "product_id:" . $linkStructure['id'];
            } elseif($linkStructure['type'] == "category") {
                $link =   "category_id:" . $linkStructure['id'];
            } elseif($linkStructure['type'] == "filter") {
                $link =   "filter:" . $linkStructure['id'];
            }else{
                $link =   "url:http://wwww." . $linkStructure['id'];
            }

            $data[] = [
                'imageLink' => "".$item->getImageUrl(),
                'title' => $item->title,
                'link' => $link,
            ];
        }
        return ReturnStatus::success( $data);
    }




}
