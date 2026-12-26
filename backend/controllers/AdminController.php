<?php

namespace backend\controllers;

use common\components\FileManager;
use common\models\group\GroupAdmins;
use common\models\Main;
use Yii;
use common\models\User;
use common\models\UserSearch;
use yii\helpers\Html;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

/**
 * UserController implements the CRUD actions for User model.
 */
class AdminController extends MainController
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
     * Lists all User models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new UserSearch();
        $params = Yii::$app->request->queryParams;
        $params['UserSearch']['role'] = User::ROLE_ADMIN;

        $dataProvider = $searchModel->search($params);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single User model.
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
     * Creates a new User model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        return $this->actionUpdate(0);
    }

    /**
     * Updates an existing User model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        if ($id == 0) {
            $model = new User();
            $model->scenario = User::SCENARIO_SIGNUP;
        } else {
            $model = $this->findModel($id);
        }

        $model->role = $model::ROLE_ADMIN;
        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {

                if (!empty(Yii::$app->request->post()['User']['groups'])) {
                    GroupAdmins::deleteAll(['user_id' => Yii::$app->user->getId()]);
                    $groups = Yii::$app->request->post()['User']['groups'];
                    foreach ($groups as $group) {
                        $newGroup = new GroupAdmins();
                        $newGroup->user_id = Yii::$app->user->getId();
                        $newGroup->group_id = $group;
                        $newGroup->save();
                    }
                }
                Yii::$app->session->setFlash('success', ' با موفقیت ثبت شد');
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
     * Deletes an existing User model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', ' با موفقیت حذف شد');
        return $this->redirect(['index']);
    }

    /**
     * Finds the User model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return User the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        $model = User::find()->andWhere(['id' => $id])->andWhere(['role' => User::ROLE_ADMIN])->one();
        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
