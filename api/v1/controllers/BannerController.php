<?php

namespace api\v1\controllers;

use common\components\ReturnStatus;
use common\components\shop\Credit;
use common\models\Category;
use common\models\general\Banner;
use common\models\general\BannerPostionLayout;
use common\models\general\File;
use common\models\general\Slider;
use common\models\general\SliderItems;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\Html;
use yii\web\JsExpression;


class BannerController extends MainController
{

    public function actionMain()
    {
        $position = Yii::$app->request->get('position');
        if (empty($position)) {
            $position = Banner::POSITION_MOBILE_AFTER_ONSALE;
        }
        $data = [];
        $mainBanner = Banner::find()
            ->where(['active' => Banner::STATUS_ACTIVATE, 'position' => $position])
//            ->where(['active' => Banner::STATUS_ACTIVATE])
            ->andWhere(['<=', 'start_date', time()])
            ->andWhere(['>=', 'end_date', time()])
            ->indexBy('id')
            ->all();

        $layout = BannerPostionLayout::find()->where(['position_id' => $position])->all();
        $result = [];
        foreach ($layout as $bpos){
            $no = explode("-",$bpos->possition_number);
            if(isset($mainBanner[$bpos->banner_id])){
                $banner = $mainBanner[$bpos->banner_id];
                $result[$no[0]][$no[1]] = [
                    "title" => $banner->title,
                    "image" => $banner->getImage()."",
                    "url" => $banner->url
                ];
            }
        }
        return ReturnStatus::success($result);


        foreach ($mainBanner as $index => $banner){
            $result[ceil($index/2)] = [
                "title" => $banner->title,
                "image" => $banner->getImage()."",
                "url" => $banner->url
            ];
        }
        if (empty($mainBanner)) {
            return ReturnStatus::success($result);
        }

        $size = [1, 0.5];
        foreach ($mainBanner as $banner) {
            $data['positions'][0]["position_".$banner->position][] = [
                'title' => $banner->title,
//                'position' => $banner->position,
                'image' => $banner->getImage()."",
                'url' => $banner->url,
                'size' => $size[rand(0,1)]
            ];
        }

        return ReturnStatus::success($data);
    }


}
