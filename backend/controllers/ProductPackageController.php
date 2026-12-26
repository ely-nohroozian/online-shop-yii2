<?php

namespace backend\controllers;

use common\models\product\package\ProductPackageProduct;
use Yii;
use common\models\product\ProductPackage;
use common\models\product\ProductPackageSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Html;

/**
 * ProductPackageController implements the CRUD actions for ProductPackage model.
 */
class ProductPackageController extends MainController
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
     * Lists all ProductPackage models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ProductPackageSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ProductPackage model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new ProductPackage model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        return $this->actionUpdate(0);
    }

    /**
     * Updates an existing ProductPackage model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {


        if ($id == 0) {
            $model = new ProductPackage();
        } else {
            $model = $this->findModel($id);
        }
        $product_package = new ProductPackageProduct();

        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {

                $pp = Yii::$app->request->post('ProductPackageProduct');


                $model->deleteChild();
                foreach ($pp['product_id'] as $key => $product_id) {
                    $child = new ProductPackageProduct();
                    $child->product_id = $product_id;
                    $child->description = $pp['description'][$key];
                    $child->package_id = $model->id;
                    $child->save();
                }


                Yii::$app->session->setFlash('success', Yii::t('app', 'Save Success.'));
                return $this->redirect(['index', 'id' => $model->id]);

            } else {
                Yii::$app->session->setFlash('error', Html::errorSummary($model));
            }
        }

        return $this->render('update', [
            'model' => $model,
            'product_package' => $product_package,
        ]);
    }

    /**
     * Deletes an existing ProductPackage model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the ProductPackage model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ProductPackage the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ProductPackage::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
