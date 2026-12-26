<?php

namespace backend\controllers;


use Yii;
use common\models\product\ProductBestSale;
use common\models\product\ProductBestSaleSearch;
use yii\validators\ValidationAsset;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Html;
use yii\web\Response;
use common\models\product\Product;
use common\models\buy\Factor;
use common\models\buy\Cart;
use yii\db\Expression;
use yii\db\Query;

/**
 * BestSaleController implements the CRUD actions for ProductBestSale model.
 */
class BestSaleController extends MainController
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
     * Lists all ProductBestSale models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ProductBestSaleSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ProductBestSale model.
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
     * Creates a new ProductBestSale model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        return $this->actionUpdate(0);
    }

    /**
     * Updates an existing ProductBestSale model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {

        if ($id == 0) {
            $model = new ProductBestSale();
        } else {
            $model = $this->findModel($id);
        }


        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', Yii::t('app', 'Save Success.'));
            return $this->redirect(['index', 'id' => $model->id]);
        } else {
            Yii::$app->session->setFlash('error', Html::errorSummary($model));
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing ProductBestSale model.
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
     * Finds the ProductBestSale model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ProductBestSale the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ProductBestSale::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionCalculate()
    {
        ProductBestSale::deleteAll();
        $exp1 = new Expression('0 as count');
        $exp2 = new Expression('SUM( `count` ) as count');
        $query1 =  (new Query())
            ->select([
                'product_id' ,
                $exp2
            ])
            ->from(Cart::tableName())
            ->leftJoin(Factor::tableName() , Cart::tableName().'.factor_id='.Factor::tableName().'.id')
            ->where([ Factor::tableName().'.status' => Factor::STATUS_COMPLETED]);


        $query2 = Product::find()
            ->select([
                Product::tableName().'.id' ,
                $exp1
            ])
            ->union($query1);

        $results = (new Query())->select(['id' , $exp2])->from($query2)->groupBy('id')->all();

        if(!empty($results)){

            foreach ($results as $result){
                if(!empty(array_filter($result))){
                    $model = new ProductBestSale();
                    $model->product_id = $result['id'];
                    $model->order = $result['count'];
                    $model->save();
                }
            }
        }
        Yii::$app->session->setFlash('success', ' با موفقیت محاسبه شد');
        return $this->redirect(['index']);

    }

    public function actionEditOrder()
    {
        $request = Yii::$app->request;
        if ($request->post('hasEditable')) {
            \Yii::$app->response->format = Response::FORMAT_JSON;
            $Class = $request->post('ProductBestSale');
            $keys = array_keys($Class);
            $value = $Class[$keys[0]]['order'];

            // instantiate your book model for saving
            $id = Yii::$app->request->post('editableKey');
            $model = ProductBestSale::findOne(['id' => $id]);
            $model->order = $value;
            $model->save();
            return ['output' => $value, 'message' => ''];
        }
    }
}
