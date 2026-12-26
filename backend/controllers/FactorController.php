<?php

namespace backend\controllers;

use common\models\buy\Cart;
use common\models\product\Product;
use kartik\mpdf\Pdf;
use Yii;
use common\models\buy\Factor;
use common\models\buy\FactorSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Html;

/**
 * FactorController implements the CRUD actions for Factor model.
 */
class FactorController extends MainController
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
     * Lists all Factor models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new FactorSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Factor model.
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
     * Creates a new Factor model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        return $this->actionUpdate(0);
    }

    /**
     * Updates an existing Factor model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {

        if ($id == 0) {
            $model = new Factor();
        } else {
            $model = $this->findModel($id);
        }

        $cardModel = new Cart();

        if ($cardModel->load(Yii::$app->request->post())) {
            if((int) $cardModel->count == 0){
                $cardModel->count = 1;
            }

            $existCart = Cart::find()
                ->andWhere(['product_id' => $cardModel->product_id])
                ->andWhere(['factor_id' => $model->id])
                ->one();

            if(!empty($existCart)){
                $existCart->count += $cardModel->count;
                $existCart->save();
            }else{
                $product = Product::findOne(['id' => $cardModel->product_id]);
                $cardModel->factor_id = $model->id;
                $cardModel->price = $product->price;
                $cardModel->price = $product->price;
                $cardModel->save();
            }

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
     * Deletes an existing Factor model.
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
     * Finds the Factor model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Factor the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Factor::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionFactor($id, $download = false)
    {
        $model = $this->findModel($id);

        $content =  $this->renderPartial('factor', [
            'model' => $model,
        ]);

        if($download !== false){
            $tmp = tempnam(Yii::getAlias("@temp"), "view_pdf");

            Yii::$app->html2pdf
                ->convert($content)
                ->saveAs($tmp);
            return Yii::$app->response->sendFile($tmp, 'Factor_' . $id . '.pdf');

        }
        return $content;

    }

    public function actionCardDelete($id){
        $cart = Cart::findOne(['id' => $id]);
        $factor_id = $cart->factor_id;
        $cart->delete();
        return $this->redirect(['update', 'id' => $factor_id]);
    }
}
