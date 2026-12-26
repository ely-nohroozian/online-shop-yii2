<?php

namespace backend\controllers;

use Yii;
use common\models\score\ScoreItems;
use common\models\score\ScoreItemsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Html;
use yii\web\Response;

/**
 * ScoreController implements the CRUD actions for ScoreItems model.
 */
class ScoreController extends MainController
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
     * Lists all ScoreItems models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ScoreItemsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ScoreItems model.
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
     * Creates a new ScoreItems model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        return $this->actionUpdate(0);
    }

    /**
     * Updates an existing ScoreItems model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {

        if ($id == 0) {
            $model = new ScoreItems();
        } else {
            $model = $this->findModel($id);
        }


        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {
                Yii::$app->session->setFlash('success', Yii::t('app', 'Save Success.'));
                return $this->redirect(['index', 'id' => $model->id]);
            } else {
                Yii::$app->session->setFlash('error', Html::errorSummary($model));
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing ScoreItems model.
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
     * Finds the ScoreItems model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ScoreItems the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ScoreItems::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionEditValue()
    {
        $request = Yii::$app->request;
        if ($request->post('hasEditable')) {
            \Yii::$app->response->format = Response::FORMAT_JSON;
            $Score = $request->post('ScoreItems');
            $keys = array_keys($Score);
            $value = $Score[$keys[0]]['value'];

            // instantiate your book model for saving
            $id = Yii::$app->request->post('editableKey');
            $model = ScoreItems::findOne(['id' => $id]);
            $model->value = $value;
            $model->save();
            return ['output' => $value, 'message' => ''];
        }
    }

    public function actionEditExpired()
    {
        $request = Yii::$app->request;
        if ($request->post('hasEditable')) {
            \Yii::$app->response->format = Response::FORMAT_JSON;
            $Score = $request->post('ScoreItems');
            $keys = array_keys($Score);
            $value = $Score[$keys[0]]['expired_at'];

            // instantiate your book model for saving
            $id = Yii::$app->request->post('editableKey');
            $model = ScoreItems::findOne(['id' => $id]);
            $model->expired_at = $value;
            $model->save();
            return ['output' => $value, 'message' => ''];
        }
    }
}
