<?php

namespace frontend\controllers;

use common\models\buy\Cart;
use common\models\product\Product;
use kartik\mpdf\Pdf;
use Yii;
use common\models\buy\Factor;
use common\models\buy\FactorSearch;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Html;

/**
 * FactorController implements the CRUD actions for Factor model.
 */
class FactorController extends MainController
{
    public $layout = "panel-layout";

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['view', 'index'],
                'rules' => [
                    [
                        'actions' => ['view', 'index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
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

        $params = Yii::$app->request->queryParams;
        $params['FactorSearch']['user_id'] = Yii::$app->user->id;
        $dataProvider = $searchModel->search($params);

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
        return $this->actionUpdate($id);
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
        $model = Factor::find()
            ->andWhere(['id' => $id])
            ->andWhere(['user_id' => Yii::$app->user->id])->one();
        if (($model) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionFactor($id, $download = false)
    {
        $model = $this->findModel($id);

        $content =  $this->renderPartial('@backend/views/factor/factor', [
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
