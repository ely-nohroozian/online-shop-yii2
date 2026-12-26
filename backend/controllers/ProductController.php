<?php

namespace backend\controllers;

use common\components\FileManager;
use common\models\CategoryProperty;
use common\models\general\Collection;
use common\models\Main;
use common\models\product\ProductLimitSales;
use common\models\product\ProductNames;
use common\models\product\ProductPriceHistory;
use common\models\product\ProductRelated;
use common\models\property\ProductPropertyAssign;
use common\models\property\ProductPropertyAssignVariant;
use common\models\property\PropertyAddedPrice;
use common\models\property\PropertyColorValue;
use common\models\property\PropertyName;
use common\models\property\PropertySelectiveValue;
use common\models\property\PropertyTextValue;
use common\models\Settings;
use Yii;
use common\models\product\Product;
use common\models\product\ProductSearch;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use common\settings\shop\Product as ProductSetting;

/**
 * ProductController implements the CRUD actions for Product model.
 */
class ProductController extends MainController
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
//                    'delete-image' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all Product models.
     * @return mixed
     */
    public function actionIndex()
    {

        $searchModel = new ProductSearch();
//            $params = array_merge(Yii::$app->request->post(), Yii::$app->request->queryParams);
        if (Yii::$app->request->isPost) {
            $params = Yii::$app->request->post();
        } else {
            $params = Yii::$app->request->queryParams;
        }
        $params['ProductSearch']['shop_id'] = yii::$app->shop->getId();

        $dataProvider = $searchModel->search($params);

        return $this->render('index', compact('dataProvider', 'searchModel'));

    }

    /**
     * Displays a single Product model.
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
     * Creates a new Product model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        return $this->actionUpdate(0);
    }

    /**
     * Updates an existing Product model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {

        if ($id == 0) {
            $model = new Product();
        } else {
            $model = $this->findModel($id);
        }


        if ($model->load(Yii::$app->request->post())) {
            $postedData = Yii::$app->request->post();
            $model->shop_id = Yii::$app->shop->getId();
            $model->status = Main::STATUS_ACTIVATE;
            $model->created_at = time();
            $history_price = (int)Yii::$app->request->post('history_price', "0");
            if ($model->save()) {
                // set new id
                $id = $model->id;



                //Save Text Properties values
                $texts = Yii::$app->request->post('PropertyTextValue');
                PropertyTextValue::deleteAll(['product_id' => $model->id]);
                if (!empty($texts) && !empty($texts['value'])) {
                    foreach ($texts['value'] as $property_id => $value) {
                        $propertyTextValue = new PropertyTextValue();
                        $propertyTextValue->property_id = $property_id;
                        $propertyTextValue->product_id = $model->id;
                        $propertyTextValue->value = $value;
                        $propertyTextValue->save();
                    }
                }


                //Save Selective Properties values
                $selections = Yii::$app->request->post('ProductPropertyAssign');
                $selections = $selections['property_id']??[];
//


                // Selective Property
                ProductPropertyAssign::deleteAll(['product_id' => $model->id]);
                if (!empty($selections)) {
                    foreach ($selections as $property_id => $values) {
                        if (!is_numeric($property_id)) {
                            continue;
                        }
                        if (is_array($values)) {
                            foreach ($values as $value) {
                                if (!empty($value)) {

                                    /**
                                     * @todo : ممکنه عبارت یه عدد باشه ولی به عنوان شناسه باشه ؛ مثلا طرف بجای انتخاب مقدار 100 را وارد کنه
                                     */
                                    if (!is_numeric($value)) {
                                        $exist = PropertySelectiveValue::find()
                                            ->andWhere(['property_id' => $property_id])
                                            ->andWhere(['value' => $value])
                                            ->one();
                                        if (empty($exist)) {
                                            $newElement = new PropertySelectiveValue();
                                            $newElement->property_id = $property_id;
                                            $newElement->value = $value;
                                            $newElement->save();
                                            $value = $newElement->id;
                                        } else {
                                            $value = $exist->id;
                                        }
                                    }

                                    $propertyTextValue = new ProductPropertyAssign();
                                    $propertyTextValue->property_id = $property_id;
                                    $propertyTextValue->product_id = $model->id;
                                    $propertyTextValue->property_value_id = $value;
                                    $propertyTextValue->save();
                                }
                            }
                        }
                    }
                }

                // Custome New Property
                $newCustomeProperty = Yii::$app->request->post('ProductPropertyAssign');
                if (isset($newCustomeProperty['d_property_name'])) {
                    $newPropertyName = $newCustomeProperty['d_property_name'];
                    foreach ($newPropertyName as $key => $_nPropertyName) {
                        // If Empty Skip
                        if (trim($_nPropertyName) == "" || !isset($newCustomeProperty['d_property_id']) || count($newCustomeProperty['d_property_id'][$key]) == 0) {
                            continue;
                        }
                        $customeProperty = new PropertyName();
                        $customeProperty->name = $_nPropertyName;
                        $customeProperty->shop_id = Yii::$app->shop->getId();
                        $customeProperty->type = $customeProperty::TYPE_SELECTIVE;
                        if ($customeProperty->save()) {
                            // Add Property to shop Category !
                            $category_property = new CategoryProperty();
                            $category_property->property_id = $customeProperty->id;
                            $category_property->category_id = current(array_keys(Yii::$app->shop->getShopCategory()));
                            if (!$category_property->save()) {
                                var_dump($category_property->getErrors());
                                die;

                            }


                            foreach ($newCustomeProperty['d_property_id'][$key] as $propertyValue) {
                                $customePropertuValues = new PropertySelectiveValue();
                                $customePropertuValues->property_id = $customeProperty->id;
                                $customePropertuValues->value = $propertyValue;
                                if ($customePropertuValues->save()) {
                                    $customePropertuAssign = new ProductPropertyAssign();
                                    $customePropertuAssign->product_id = $id;
                                    $customePropertuAssign->property_id = $customePropertuValues->property_id;
                                    $customePropertuAssign->property_value_id = $customePropertuValues->id;
                                    if (!$customePropertuAssign->save()) {
                                        var_dump($customePropertuAssign->getErrors(), $customePropertuAssign);
                                        die;
                                    }
                                } else {
                                    var_dump($customePropertuValues->getErrors());
                                    die;
                                }
                            }
                        } else {
                            var_dump($customeProperty->getErrors());
                            die;
                        }
                    }
                }

                // Property Variant Assign
                $this->_saveAssignedVariant($model);

                //Other Names
                $productOtherName = (Yii::$app->request->post('ProductNames', ['name' => []]));
                ProductNames::deleteAll(['product_id' => $model->id]);
                if(is_array($productOtherName['name'])){
                    foreach ($productOtherName['name'] as $_productName){
                        if(!empty(trim($_productName))){
                            $prNameModel = new ProductNames();
                            $prNameModel->product_id = $model->id;
                            $prNameModel->name =  $_productName;
                            $prNameModel->save();
                        }
                    }
                }

                //Related Product
                $relatedIds = (Yii::$app->request->post('ProductRelated', ['related_id' => []]));
                ProductRelated::deleteAll(['product_id' => $model->id]);
                if(is_array($relatedIds['related_id'])){
                    foreach ($relatedIds['related_id'] as $relatedId){
                        $r = new ProductRelated();
                        $r->product_id = $model->id;
                        $r->related_id = $relatedId;
                        $r->save();
                    }
                }

                // Color Property
                if (Yii::$app->request->post('color-money-effect', 0) == 1) {
                    $price = Yii::$app->request->post('PropertyAddedPrice')['new_price'];
                    $colorSelection = $selections['colorprice'];


                    foreach ($colorSelection as $key => $color) {

                        if (!empty($price[$key]) && !empty($color)) {
                            // Add Color Property
                            $propertyTextValue = new ProductPropertyAssign();
                            $propertyTextValue->property_id = PropertyName::PROPERTY_COLOR_ID;
                            $propertyTextValue->product_id = $model->id;
                            $propertyTextValue->property_value_id = $color;
                            if ($propertyTextValue->save()) {
                                $addPriceModel = new PropertyAddedPrice();
                                $addPriceModel->new_price = $price[$key];
                                $addPriceModel->property_assign_id = $propertyTextValue->id;
                                $addPriceModel->save();
                            } else {

                            }

                        }
                    }
                } else {
                    $colorSelection = $selections['color']??[];

                    if (is_array($colorSelection)) {
                        foreach ($colorSelection as $key => $color) {
                            $propertyTextValue = new ProductPropertyAssign();
                            $propertyTextValue->property_id = PropertyName::PROPERTY_COLOR_ID;
                            $propertyTextValue->product_id = $model->id;
                            $propertyTextValue->property_value_id = $color;
                            $propertyTextValue->save();
                        }

                    }
                    //var_dump($colorSelection);die;
                }

                /*
                //Save Color Properties values
                $colors = Yii::$app->request->post('PropertyColor');
                // if color is varient it should save in property price  table
                $isColorVarient = (Yii::$app->request->post('color-money-effect')) ? 1 : 0;
                if($isColorVarient){

                }

                var_dump($postedData);die;
                if ($colors) {
                    foreach ($colors as $key => $value) {
                        $propertyColorValue = new PropertyColorValue();
                        $propertyColorValue->property_id = $key;
                        $propertyColorValue->product_id = $model->id;
                        $propertyColorValue->value = $value;
                        $propertyColorValue->save();
                    }
                }
                */
                Yii::$app->session->setFlash('success', ' با موفقیت ثبت شد');
                return $this->redirect(['index', 'id' => $model->id]);
            }

        }


        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Product model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $pro = $this->findModel($id);
        $pro->delete();
        Yii::$app->session->setFlash('success', ' با موفقیت حذف شد');
        return $this->redirect(['index']);
    }


    /**
     * Finds the Product model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Product the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        $model = Product::find()
            ->andWhere(['shop_id' => Yii::$app->shop->getId()])
            ->andWhere(['id' => $id])
            ->one();
        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionDeleteImage(int $product_id)
    {
        $key = (int)Yii::$app->request->post('key', 0);
        $product = $this->findModel($product_id);
        $fileExist = $product->collection->getFiles()->andWhere(['id' => $key])->one();
        $deletedFileID = $fileExist->id;
        if (!empty($fileExist)) {
            $fileExist->delete();
            FileManager::remove($product->collection_id, $key);
        }

        if($product->image_id == null || $product->image_id == $deletedFileID){
            $files = $product->collection->files;
            if(!empty($files)){
                $product->image_id = current($files)->id;
                $product->save();
            }

        }

        return true;
    }

    public function actionSetting()
    {

        $model = new Settings();
        $data = ProductSetting::getData();

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post('Settings');

            foreach ($post['name'] as $name => $value) {
                ProductSetting::setConfig($name, $value);
            }

        }

        return $this->render('setting', [
            'model' => $model,
            'data' => $data
        ]);
    }



    private function _saveAssignedVariant($model){
        $unserKeys = [0];
        $time = time();//strtotime("-2 minute");
        $variantAssign = Yii::$app->request->post('ProductPropertyAssignVariant');
        if (!empty($variantAssign)) {
            $row = [];
            foreach ($variantAssign['price'] as $key => $value) {
                if(empty($value)){
                    $unserKeys[] = $key;
                }
                $row[$key]['price'] = $value;
                $row[$key]['stock'] = $variantAssign['stock'][$key];
            }

            foreach ($variantAssign['property_info'] as $propertyId => $_arrayPropertyValue) {
                foreach ($_arrayPropertyValue as $key => $ppValue) {
                    $row[$key]['info'][$propertyId] = $ppValue;
                }
            }

            // remove hidden filed and emptyFields
            foreach ($unserKeys as $key){
                unset($row[$key]);
            }
            $row = array_map(function ($r){
                return [
                    'price' => $r['price'],
                    'stock' => $r['stock'],
                    'info' => $r['info'],
                    'json' => json_encode($r['info']),
                ];
            }, $row);


            foreach ($row as $variant) {
                $variantModel = ProductPropertyAssignVariant::find()
                    ->andWhere(['product_id' => $model->id])
                    ->andWhere(['property_info' => $variant['json']])
                    ->one();

                if(empty($variantModel)){
                    $variantModel = new ProductPropertyAssignVariant();
                }
                $variantModel->price = $variant['price'];
                $variantModel->stock = $variant['stock'];
                $variantModel->property_info = json_encode($variant['info']);
                $variantModel->product_id = $model->id;
                        if (!$variantModel->save()) {
                            throw  new \Exception(Html::errorSummary($variantModel));
                        }

            }

            $toDeletedAssign = ProductPropertyAssignVariant::find()->andWhere(['product_id' => $model->id])
//                ->andWhere(['or',
//                ['<=', 'created_at', $time],
//                ['created_at' => null],
//                ])
                ->andWhere(['<', 'updated_at', $time])
//->createCommand()->getRawSql();var_dump($toDeletedAssign);die;
                ->all();
            foreach ($toDeletedAssign as $assign){
                $assign->delete();
            }


        }
    }
}
