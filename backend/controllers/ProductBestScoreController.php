<?php

namespace backend\controllers;

use common\models\user\product\UserProductScore;
use Yii;
use common\models\product\ProductBestScore;
use common\models\product\ProductBestScoreSearch;
use yii\db\Expression;
use yii\db\Query;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Html;
use yii\web\Response;
use common\models\product\Product;

/**
 * ProductBestScoreController implements the CRUD actions for ProductBestScore model.
 */
class ProductBestScoreController extends MainController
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
     * Lists all ProductBestScore models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ProductBestScoreSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ProductBestScore model.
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
     * Creates a new ProductBestScore model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        return $this->actionUpdate(0);
    }

    /**
     * Updates an existing ProductBestScore model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {

        if ($id == 0) {
            $model = new ProductBestScore();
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
     * Deletes an existing ProductBestScore model.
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
     * Finds the ProductBestScore model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ProductBestScore the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ProductBestScore::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionCalculate()
    {
        ProductBestScore::deleteAll();

        $query1 = (new Query())
            ->select([
                'product_id',
                new Expression('AVG(score) as scoreAvg')
            ])
            ->from(UserProductScore::tableName())
            ->groupBy('product_id');


        $query2 = Product::find()
            ->select([
                Product::tableName().'.id' ,
                new Expression('0 as scoreAvg')
            ])
            ->union($query1);


        $results = (new Query())->select(['id' , 'scoreAvg'])->from($query2)->all();

        if(!empty($results)){
            foreach ($results as $result){
                $model = new ProductBestScore();
                $model->product_id = $result['id'];
                $model->score = ($result['scoreAvg']);
                $model->save();
            }
        }
        Yii::$app->session->setFlash('success', ' با موفقیت محاسبه شد');
        return $this->redirect(['index']);

    }


    public function actionEditScore()
    {
        $request = Yii::$app->request;
        if ($request->post('hasEditable')) {
            \Yii::$app->response->format = Response::FORMAT_JSON;
            $Class = $request->post('ProductBestScore');
            $keys = array_keys($Class);
            $value = $Class[$keys[0]]['score'];

            // instantiate your book model for saving
            $id = Yii::$app->request->post('editableKey');
            $model = ProductBestScore::findOne(['id' => $id]);
            $model->score = $value;
            $model->save();
            return ['output' => $value, 'message' => ''];
        }
    }
}
