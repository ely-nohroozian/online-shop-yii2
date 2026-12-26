<?php

namespace backend\controllers;

use common\components\FileManager;
use common\models\general\SliderItems;
use common\models\product\Product;
use Yii;
use common\models\general\Slider;
use common\models\general\SliderSearch;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

/**
 * SliderController implements the CRUD actions for Slider model.
 */
class SliderController extends MainController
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
     * Lists all Slider models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new SliderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Slider model.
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
     * Creates a new Slider model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Slider();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', ' با موفقیت ثبت  شد');
            return $this->redirect(['index', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Slider model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Slider model.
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

    public function actionAdd($sliderId)
    {
        $model = new SliderItems();
//        find shop categories with childs

        $shopCategories = Yii::$app->shop->getShopCategory();
        if ($model->load(Yii::$app->request->post())) {
            $postedData = Yii::$app->request->post();
            if ($postedData['linkTypeSelect'] == SliderItems::LINK_TYPE_PRODUCT) {
                $link = [
                    'type' => 'product',
                    'id' => $postedData['SliderItems']['products']
                ];
            } else {
                $link = [
                    'type' => 'category',
                    'id' => $postedData['SliderItems']['categories']
                ];

            }

            $model->link = json_encode($link);
            $model->slider_id = $sliderId;
            $model->save();

            $file = UploadedFile::getInstance($model, 'images');
            if($file){
                $image = FileManager::uploadSlider($file, $sliderId, $model->id);
            }
            Yii::$app->session->setFlash('success', ' با موفقیت ثبت شد');

            return $this->redirect(['index', 'id' => $sliderId]);

        }


        return $this->render('add', [
            'shopCategories' => $shopCategories,
            'model' => $model
        ]);
    }


    public function actionEditSlid($id){
        $model =  SliderItems::findOne(['id' => $id]);
//        find shop categories with childs

        $shopCategories = Yii::$app->shop->getShopCategory();
        if ($model->load(Yii::$app->request->post())) {
            $postedData = Yii::$app->request->post();
            if ($postedData['linkTypeSelect'] == SliderItems::LINK_TYPE_PRODUCT) {
                $link = [
                    'type' => 'product',
                    'id' => $postedData['SliderItems']['products']
                ];
            } else {
                $link = [
                    'type' => 'category',
                    'id' => $postedData['SliderItems']['categories']
                ];

            }
            $model->link = json_encode($link);
            $model->save();
            Yii::$app->session->setFlash('success', ' با موفقیت ثبت شد');
            return $this->redirect(['view', 'id' => $model->slider_id]);

        }


        return $this->render('add', [
            'shopCategories' => $shopCategories,
            'model' => $model
        ]);
    }
    public function actionDelSlid($id){
        $model = SliderItems::find()->where(['id' => $id])->one();
        $model->delete();
        unlink(FileManager::getBasePath(FileManager::$SECTION_SLIDER) . DIRECTORY_SEPARATOR . 1 . DIRECTORY_SEPARATOR . $model->slider_id . DIRECTORY_SEPARATOR . md5($model->id) . '.jpg');
        Yii::$app->session->setFlash('success', ' با موفقیت حذف شد');
        return $this->redirect(['view', 'id' => $model->slider_id]);
    }
    /**
     * Finds the Slider model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Slider the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Slider::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
