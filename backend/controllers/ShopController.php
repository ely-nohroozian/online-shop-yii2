<?php

namespace backend\controllers;

use common\components\FileManager;
use common\models\general\City;
use common\models\general\Collection;
use common\models\Main;
use common\models\Settings;
use common\models\shop\ShopCategory;
use common\models\shop\ShopSearch;
use common\models\shop\Shop;
use common\settings\Shop as ShopSetting;
use common\settings\shop\Product as ProductSetting;
use Yii;
use yii\helpers\Json;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

/**
 * ShopController implements the CRUD actions for Shop model.
 */
class ShopController extends MainController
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
     * Lists all Shop models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ShopSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Shop model.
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
     * Creates a new Shop model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Shop();

        if ($model->load(Yii::$app->request->post())) {
            $model->status = Main::STATUS_ACTIVATE ;
            $model->save();
            $categories = Yii::$app->request->post('Shop')['categories'];
            foreach ($categories as $cat=>$value){
                $shopCat = new ShopCategory();
                $shopCat->shop_id = $model->id;
                $shopCat->category_id = $value;
                $shopCat->save();
            }
            Yii::$app->session->setFlash('success', ' با موفقیت ثبت شد');
            return $this->redirect(['index', 'id' => $model->id]);

        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Shop model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', ' با موفقیت ثبت شد');
            return $this->redirect(['index', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Shop model.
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
     * Finds the Shop model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Shop the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Shop::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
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

    public function actionSetting(){

        $model = new Settings();
        $data = ShopSetting::getData();

        if(Yii::$app->request->isPost){

            $post = Yii::$app->request->post('Settings');

            foreach ($post['name'] as $name => $value){
                ShopSetting::setConfig($name, $value);
            }

        }

        return $this->render('setting', [
            'model' => $model,
            'data' =>  $data
        ]);
    }
}
