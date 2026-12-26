<?php

namespace backend\controllers;

use common\models\Category;
use common\models\product\ProductFilters;
use common\settings\shop\Product;
use Yii;
use common\models\buy\Address;
use common\models\buy\AddressSearch;
use yii\helpers\Json;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Html;

/**
 * AddressController implements the CRUD actions for Address model.
 */
class DashboardController extends MainController
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all Address models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new AddressSearch();
        $params = Yii::$app->request->queryParams;
        $params['AddressSearch']['user_id'] = Yii::$app->user->id;
        $dataProvider = $searchModel->search($params);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionWidgets(){
        switch (Yii::$app->get('linkto-widget')){
            case 'product':
                $data = \common\models\product\Product::find()->orderBy('name asc')->select('name', 'id')->all();
            case 'category':
                $data = Category::find()->where(['parent_id' => null])->orderBy('name asc')->select('name', 'id')->all();
            case 'filter':
                $data = ProductFilters::find()->orderBy('name asc')->select(['title' => 'name', 'id'])->all();
        }
    }
}
