<?php

namespace frontend\controllers;

use common\models\user\UserWallet;
use common\models\user\UserWalletLogSearch;
use common\models\user\UserWalletSearch;
use Yii;
use common\models\buy\Address;
use common\models\buy\AddressSearch;
use yii\filters\AccessControl;
use yii\helpers\Json;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Html;

/**
 * AddressController implements the CRUD actions for Address model.
 */
class WalletController extends MainController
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
                'only' => ['update', 'create', 'index'],
                'rules' => [
                    [
                        'actions' => ['update', 'create', 'index'],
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
     * Lists all Address models.
     * @return mixed
     */
    public function actionIndex()
    {

        $wallet = UserWallet::findOne(['user_id' => Yii::$app->user->id]);
        $walelt_id = 0;
        if(!empty($wallet)){
            $walelt_id = $wallet->id;
        }
        $searchModel = new UserWalletLogSearch();
        $params  = Yii::$app->request->queryParams;
        $params['UserWalletLogSearch']['wallet_id'] = $walelt_id;
        $dataProvider = $searchModel->search($params);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'wallet' => $wallet
        ]);
    }

    /**
     * Displays a single Address model.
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
     * Creates a new Address model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        return $this->actionUpdate(0);
    }

    /**
     * Updates an existing Address model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {


        if($id==0){
            $model = new Address();
        }else{
            $model = $this->findModel($id);
        }

        if ($model->load(Yii::$app->request->post())) {
            $model->user_id = Yii::$app->user->id;
            if( $model->save()){
                Yii::$app->session->setFlash('success', Yii::t('app', 'Save Success.'));
                if(Yii::$app->request->get('refer', false)){
                    return $this->redirect(urldecode(Yii::$app->request->get('refer')));
                }
                return $this->redirect(['index', 'id' => $model->id]);
            }
        }else{
            if(!empty($model->getErrors())){
                Yii::$app->session->setFlash('error', Html::errorSummary($model));
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Address model.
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
     * Finds the Address model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Address the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Address::findOne(['id' => $id, 'user_id' => Yii::$app->user->id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionCitylist()
    {
        $out = [];
        $selected = "";
        if (isset($_POST['depdrop_parents'])) {
            $id = end($_POST['depdrop_parents']);
            $list = \common\models\general\City::find()->andWhere(['state_id' => $id])->asArray()->all();
            $param1 = null;

            if (!empty($_POST['depdrop_params'])) {
                $params = $_POST['depdrop_params'];
                $param1 = $params[0]; // get the value of input-type-1
                $selected = $param1;
            }

            if ($id != null && count($list) > 0) {

                foreach ($list as $i => $account) {
                    $out[] = ['id' => $account['id'], 'name' => $account['name']];

                }
                // Shows how you can preselect a value
                return Json::encode(['output' => $out, 'selected' => $selected]);
                // return;
            }
        }
        return Json::encode(['output' => '', 'selected' => $selected]);
    }


}
