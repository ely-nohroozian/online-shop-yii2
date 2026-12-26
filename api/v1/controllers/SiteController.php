<?php

namespace api\v1\controllers;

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


class SiteController extends MainController
{
    public function actionMenu(){
        return ReturnStatus::success([
            [
                'title' => 'ارتباط با کارشناس',
                'icon' => 'https://www.example.com/themes/default/img/menu-icons/project-manager.png',
                'url' => 'https://www.example.com/site/contact-expert?mobile=true'
            ],
            [
                'title' => 'خرید عمده',
                'icon' => 'https://www.example.com/themes/default/img/menu-icons/bulk-buying.png',
                'url' => 'https://www.example.com/product/wholesale?mobile=true',
            ],
            [
                'title' => 'کیف پول',
                'icon' => 'https://www.example.com/themes/default/img/menu-icons/wallet.png',
                'url' => 'https://www.example.com/wallet/index?mobile=true'
            ],
            [
                'title' => 'سفارش محصولاتی که موجود نداریم',
                'icon' => 'https://www.example.com/themes/default/img/menu-icons/empty-box.png',
                'url' => 'https://www.example.com/product/request?mobile=true'
            ],
            [
                'title' => 'قوانین',
                'icon' => 'https://www.example.com/themes/default/img/menu-icons/copy.png',
                'url' => 'https://www.example.com/site/policies?mobile=true'
            ],
            [
                'title' => 'درباره ما',
                'icon' => 'https://www.example.com/themes/default/img/menu-icons/telephone.png',
                'url' => 'https://www.example.com/site/about?mobile=true'
            ],
        ]);
    }

}
