<?php

namespace backend\controllers;

use common\components\FileManager;
use \common\models\general\BannerPostionLayout;
use common\models\CategoryProperty;
use common\models\CategoryPropertySearch;
use common\models\general\Banner;
use common\models\general\BannerSearch;
use common\models\general\Collection;
use common\models\property\PropertyNameSearch;
use common\models\Settings;
use Yii;
use common\models\Category;
use common\models\CategorySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

/**
 * CategoryController implements the CRUD actions for Category model.
 */
class BannerController extends MainController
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
     * Lists all banner models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new BannerSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);


        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Banner model.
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
     * Creates a new Banner model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        return $this->actionUpdate(0);
    }



    /**
     * Updates an existing Banner model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        if($id == 0){
            $model = new Banner();

        }else{
            $model = $this->findModel($id);
        }

        if ($model->load(Yii::$app->request->post())) {
            if($model->save()){
                $file = UploadedFile::getInstance($model, 'image');
                if($file){
                    if(empty($model->collection_id)){
                        $collection = new Collection();
                        $collection->save();
                        $model->collection_id = $collection->id;
                        $model->save();
                    }
                    // Delete all files
                    if(!empty($model->collection)){
                        $model->collection->deleteFiles();
                    }
                    // Upload
                    $model->collection->addFile($file);
                }
                Yii::$app->session->setFlash('success', ' با موفقیت ثبت شد');
                return $this->redirect(['index', 'id' => $model->id]);
            }
        }
        return $this->render('update', [
            'model' => $model,

        ]);
    }

    /**
     * Deletes an existing Banner model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        if(!empty($model->collection)){
            $model->collection->delete();
        }
        /**
         * @todo
         */
        $model->delete();
        Yii::$app->session->setFlash('success', ' با موفقیت حذف شد');
        return $this->redirect(['index']);
    }

    /**
     * Finds the Banner model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Banner the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Banner::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionDeleteImage(int $id)
    {
        $key = (int)Yii::$app->request->post('key', 0);
        $model = $this->findModel($id);
        $fileExist = $model->collection->getFiles()->andWhere(['id' => $key])->one();
        if (!empty($fileExist)) {
            $fileExist->delete();
            FileManager::remove($model->collection_id, $key);
        }
        return true;
    }

    public function actionLayout(){
        $position = Yii::$app->request->get('position');
        if (empty($position)) {
            $position = Banner::POSITION_MOBILE_AFTER_ONSALE;
        }

        if(Yii::$app->request->isPost){
            BannerPostionLayout::deleteAll(['=', 'position_id', $position]);
            $posts = Yii::$app->request->post();

            foreach ($posts['BannerPostionLayout']['banner_id'] as $pos => $banner) {
                if(!empty($banner)){
                    $new =  new BannerPostionLayout();
                    $new->position_id = $position;
                    $new->possition_number = $pos;
                    $new->banner_id = $banner;
                    if(!$new->save()){
                        var_dump($new->getErrors());
                    }
                }
            }
            Yii::$app->session->setFlash('success', ' با موفقیت ثبت شد');
            return $this->redirect(['layout']);
        }
        $data = [];
        $mainBanner = Banner::find()
            ->where(['active' => Banner::STATUS_ACTIVATE, 'position' => $position])
            ->andWhere(['<=', 'start_date', time()])
            ->andWhere(['>=', 'end_date', time()])
            ->all();

        $model =  new BannerPostionLayout();
        return $this->render('layout', [
            'banners' => $mainBanner,
            'model' => $model,
            'all' => BannerPostionLayout::find()->where(['=', 'position_id', $position])->indexBy('possition_number')->asArray()->all()

        ]);

    }
}
