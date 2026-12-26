<?php

namespace backend\controllers;

use common\models\product\ProductFiltersProperty;
use common\models\property\PropertyName;
use common\models\property\PropertySelectiveValue;
use common\settings\shop\Product as ProductSetting;
use Yii;
use common\models\product\ProductFilters;
use common\models\product\ProductFiltersSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Html;

/**
 * ProductFiltersController implements the CRUD actions for ProductFilters model.
 */
class ProductFiltersController extends MainController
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
     * Lists all ProductFilters models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ProductFiltersSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ProductFilters model.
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
     * Creates a new ProductFilters model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        return $this->actionUpdate(0);
    }

    /**
     * Updates an existing ProductFilters model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {

        // DynamicFilter
        $activeProperties = ProductSetting::getConfig('active_filter');
        $propertyList = [];
        foreach ($activeProperties as $peroperty) {
            $propertyObject = PropertyName::findOne($peroperty);
            $propertyLabel = "";
            if(!empty($propertyObject)){
                $propertyLabel = $propertyObject->name;
            }
            $propertySubVals = [];
            $propertyValues = PropertySelectiveValue::find()
                ->where(['property_id' => $peroperty])
//                ->createCommand()->getRawSql();var_dump($propertyValues);continue;
                ->all();
            foreach ($propertyValues as $value) {
                $propertySubVals[] = [
                    'id' => $value->id,
                    'title' => $value->value,
                ];
            }
            $propertyList[] = [
                'title' => $propertyLabel,
                'name' => "property_" . $peroperty,
                'type' => 'checkbox',
                'values' => $propertySubVals,
            ];
        }

        if($id==0){
            $model = new ProductFilters();
        }else{
            $model = $this->findModel($id);
        }


        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $ProductFiltersProperty = Yii::$app->request->post('ProductFiltersProperty');
            $modelPFP = ProductFiltersProperty::find()->where(['=', 'filter_id', $model->id])->one();
            if(!empty($modelPFP)){
                $modelPFP->delete();
            }

            if(!empty($ProductFiltersProperty['property_id']) && is_array($ProductFiltersProperty['property_id'])){
                foreach ($ProductFiltersProperty['property_id'] as $key => $values){
                    $ppid = str_replace('property_','', $key);
                    if(!empty($values)){
                        foreach ($values as $propertyValue){
                            if(!empty($propertyValue) && !empty($ppid)){
                                $modelPFP = new ProductFiltersProperty();
                                $modelPFP->filter_id =  $model->id;
                                $modelPFP->property_id = $ppid;
                                $modelPFP->property_value = $propertyValue;
                                if(!$modelPFP->save()){
                                    var_dump($modelPFP->getErrors());die;
                                }
                            }

                        }
                    }
                }
            }
            Yii::$app->session->setFlash('success', Yii::t('app', 'Save Success.'));
            return $this->redirect(['index', 'id' => $model->id]);
        }else{
            Yii::$app->session->setFlash('error', Html::errorSummary($model));
        }

        return $this->render('update', [
            'model' => $model,
            'propertyList' => $propertyList,
        ]);
    }

    /**
     * Deletes an existing ProductFilters model.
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
     * Finds the ProductFilters model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ProductFilters the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ProductFilters::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
