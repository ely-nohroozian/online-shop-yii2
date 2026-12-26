<?php

namespace frontend\controllers;

use common\models\product\ProductSearch;
use Yii;
use common\models\product\ProductBookmark;
use yii\filters\VerbFilter;

/**
 * BookmarkController implements the CRUD actions for ProductBookmark model.
 */
class BookmarkController extends MainController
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
     * Lists all ProductBookmark models.
     * @return mixed
     */
    public function actionIndex()
    {

        $products = ProductBookmark::find()->andWhere(['user_id' => Yii::$app->user->getId()])->indexBy('product_id')->all();
        if(empty($products)){
            $productList = [0];
        }else{
            $productList = array_keys($products);
        }

        $searchModel = new ProductSearch();
        $dataProvider = $searchModel->search([
            'ProductSearch' => ['id' => $productList]
        ]);



        return $this->render('../product/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

}
