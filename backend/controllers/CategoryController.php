<?php

namespace backend\controllers;

use common\components\FileManager;
use common\models\CategoryProperty;
use common\models\CategoryPropertySearch;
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
use \common\settings\shop\Category as CategorySetting;
/**
 * CategoryController implements the CRUD actions for Category model.
 */
class CategoryController extends MainController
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
     * Lists all Category models.
     * @return mixed
     */
    public function actionIndex()
    {
        $default = ['CategorySearch' => ['parent_id' => null]];
        $params = Yii::$app->request->queryParams;

        $default['CategorySearch'] = array_merge($default['CategorySearch'], isset($params['CategorySearch'])?$params['CategorySearch']:[]);

        $searchModel = new CategorySearch();
        $dataProvider = $searchModel->search($default);


        $masterCategory = CategorySetting::getConfig('main_category');
        $specialCategory = CategorySetting::getConfig('special_category');


        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'masterCategory' => $masterCategory,
            'specialCategory' => $specialCategory,
        ]);
    }

    /**
     * Displays a single Category model.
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
     * Creates a new Category model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        return $this->actionUpdate(0);
    }


    public function actionProperty(){

        $params = Yii::$app->request->queryParams;
        $searchModel = new PropertyNameSearch();
        $dataProvider = $searchModel->search($params);

        return $this->render('property', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);


    }

    public function actionAssignCat($id){

        $model = new CategoryProperty();
        $model->property_id = $id;

        $searchModel = new CategoryPropertySearch();
        $params['CategoryPropertySearch']['property_id'] = $id;
        $dataProvider = $searchModel->search($params);


        if ($model->load(Yii::$app->request->post())) {

            $cats = Yii::$app->request->post('CategoryProperty')['category_id'];
            foreach ($cats as $cat=>$value){
                $newAdd = new CategoryProperty();
                $newAdd->category_id = $value;
                $newAdd->property_id = $id;
                $newAdd->save();

            }
            return $this->render('assign_cat', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'model' => $model,
            ]);
        }

        return $this->render('assign_cat', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);

    }

    public function actionDeleteAssign($catId , $propertyId)
    {
        $assign = CategoryProperty::find()
            ->where(['category_id'=> $catId])
            ->andWhere(['property_id'=> $propertyId])
            ->one();
        if($assign){
            Yii::$app->session->setFlash('success', ' با موفقیت ثبت شد');
            $assign->delete();
        }else{
            Yii::$app->session->setFlash('warning', ' حذف نشد');
        }



        return $this->redirect(['assign-cat' , 'id' => $propertyId]);
    }
    /**
     * Updates an existing Category model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $params = [];
        if($id == 0){
            $model = new Category();
            $params = Yii::$app->request->get('CategorySearch', ['parent_id'=> null]);
            $model->parent_id = $params['parent_id'];

        }else{
            $model = $this->findModel($id);
        }


        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            $file = UploadedFile::getInstance($model, 'icon');

            if($file){
                if(empty($model->collection_id)){
                    $collection = new Collection();
                    $collection->save();
                    $model->collection_id = $collection->id;
                    $model->save();
                }
                // Delete all files
                $model->collection->deleteFiles();
                // Upload
                $model->collection->addFile($file);
            }

            Yii::$app->session->setFlash('success', ' با موفقیت ثبت شد');
            return $this->redirect(['index', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'params'=>$params

        ]);
    }

    /**
     * Deletes an existing Category model.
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
     * Finds the Category model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Category the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Category::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionSetmain($id){
        $params = Yii::$app->request->get('CategorySearch', ['parent_id'=> null]);
        CategorySetting::setConfig('main_category', $id);
        return $this->redirect(['index', $params]);
    }

    public function actionSetspecial($id){
        $params = Yii::$app->request->get('CategorySearch', ['parent_id'=> null]);
        CategorySetting::setConfig('special_category', $id);
        return $this->redirect(['index', $params]);
    }

    public function actionDeleteImage(int $category_id)
    {
        $key = (int)Yii::$app->request->post('key', 0);
        $category = $this->findModel($category_id);
        $fileExist = $category->collection->getFiles()->andWhere(['id' => $key])->one();
        if (!empty($fileExist)) {
            $fileExist->delete();
            FileManager::remove($category->collection_id, $key);
        }
        return true;
    }

}
