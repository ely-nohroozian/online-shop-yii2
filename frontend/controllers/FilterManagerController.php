<?php

namespace frontend\controllers;

use common\components\shop\FilterManager;
use common\models\Ideas;
use common\models\property\PropertyName;
use common\models\property\PropertySelectiveValue;
use common\models\RequirementSearch;
use common\models\Requirement;
use common\models\ideas\Requirement as IdeasRequirement;
use common\models\shop\ShopFilters;
use common\models\User;
use common\models\UserSearch;
use PHPUnit\Util\Filter;
use Yii;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * Site controller
 */
class FilterManagerController extends MainController
{
    /**
     * {@inheritdoc}
     */
    /*
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

*/

    public function actionList()
    {
        $filterManager = new FilterManager();
        if (Yii::$app->request->isPost) {
            $filtersID = Yii::$app->request->post('filter');
            if (!empty($filtersID) && is_array($filtersID)) {
                $filtersID = array_map('intval', $filtersID);

                // submited id isvalid
                $property_ids = PropertyName::find()
                    ->andWhere(['id' => $filtersID])
                    ->andWhere(['shop_id' => Yii::$app->shop->getId()])
                    ->indexBy('id')
                    ->all();
                ShopFilters::deleteAll(['shop_id' => Yii::$app->shop->getId()]);
                foreach ($property_ids as $key => $val) {
                    $filter = new ShopFilters();
                    $filter->shop_id = Yii::$app->shop->getId();
                    $filter->property_id = $key;
                    $filter->save();
                }
            }


        }
        return $this->renderPartial('list', ['model' => $filterManager->getProperties()]);
    }


}
