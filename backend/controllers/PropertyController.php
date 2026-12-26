<?php

namespace backend\controllers;

use common\models\CategoryProperty;
use common\models\general\City;
use common\models\product\Product;
use common\models\property\ProductPropertyAssign;
use common\models\property\PropertyColorValue;
use common\models\property\PropertyName;
use common\models\property\PropertyNameSearch;
use common\models\property\PropertySelectiveValue;
use common\models\property\PropertyTextValue;
use common\models\Shop;
use common\models\User;
use Yii;
use common\models\Category;
use common\models\CategorySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * CategoryController implements the CRUD actions for Category model.
 */
class PropertyController extends MainController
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


    public function actionIndex()
    {
        $params = Yii::$app->request->queryParams;
        $searchModel = new PropertyNameSearch();
        $params['PropertyNameSearch']['type'] = Yii::$app->request->get('type');
        $dataProvider = $searchModel->search($params);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);

    }

    public function actionCreate($id = null)
    {
        if (is_null($id)) {
            $model = new PropertyName();
        } else {
            $model = PropertyName::findOne(['id' => $id]);
        }
        $modelValue = new PropertySelectiveValue();
        $values = PropertySelectiveValue::findAll(['property_id' => $model->id]);

        if ($model->load(Yii::$app->request->post())) {
            $model->shop_id = Yii::$app->session->get('shopDetail') ? Yii::$app->session->get('shopDetail')->id : 1;
            if($model->save()){
                // inja ra bekhatere namayes dar safe mahsool ezafe kardam
                // ghabaln bar hasbe daste bandi boode fk konam
                // badan bar hasbe yek daste bandi dg shode in dastan
                $catPropertyExist = CategoryProperty::find()->andWhere(['property_id' => $model->id])->one();
                if(empty($catPropertyExist)){
                    $category_property = new CategoryProperty();
                    $category_property->property_id = $model->id;
                    $category_property->category_id = current(array_keys(Yii::$app->shop->getShopCategory()));
                    $category_property->save();

                }
            }


            Yii::$app->session->setFlash('success', ' با موفقیت ثبت شد');

        }


        return $this->render('create', [
            'model' => $model,
            'values' => $values,
            'modelValue' => $modelValue,

        ]);
    }

    public function actionDelete($id)
    {
        /*
        $productAssign = ProductPropertyAssign::findOne(['property_id' => $id]);
        $propertySelective = PropertySelectiveValue::findOne(['property_id' => $id]);
        $categoryProperty = CategoryProperty::findOne(['property_id' => $id]);
        if ($productAssign || $propertySelective || $categoryProperty) {
            Yii::$app->session->setFlash('warning', 'حذف امکان پذیر نیست');
        } else {
            Yii::$app->session->setFlash('success', ' با موفقیت حذف شد');
        }
        */
        PropertyName::findOne(['id' => $id])->delete();
        return $this->redirect(['index']);
    }

    public function actionSetSelectiveValue()
    {
        $property_id = Yii::$app->request->get('id');
        $modelValue = new PropertySelectiveValue();
        $modelValue->property_id = $property_id;

        $model = PropertyName::findOne(['id' => $property_id]);
        $values = PropertySelectiveValue::findAll(['property_id' => $property_id]);

        if ($modelValue->load(Yii::$app->request->post())) {
            $values = PropertySelectiveValue::findAll(['property_id' => $property_id]);
            $modelValue->save();
            Yii::$app->session->setFlash('success', ' با موفقیت ثبت شد');
            $this->refresh();
        }
        return $this->render('create', [
            'model' => $model,
            'values' => $values,
            'modelValue' => $modelValue,

        ]);
    }

    public function actionDelValue()
    {
        $id = Yii::$app->request->get('id');
        $productAssign = ProductPropertyAssign::findOne(['property_value_id' => $id]);

        if ($productAssign) {
            return false;
        } else {
            PropertySelectiveValue::findOne(['id' => $id])->delete();
            return true;
        }

    }


    protected function findModel($id)
    {
        if (($model = Category::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionGetSelectiveShopProperty()
    {
        $shopId = Yii::$app->shop->getId();
        $property = PropertyName::find()
            ->andWhere(['shop_id' => $shopId])
            ->andWhere(['type' => PropertyName::TYPE_SELECTIVE])
            ->orderBy('name asc')
            ->asArray()
            ->all();

        $result = [];
        foreach ($property as $key => $pp) {
            $result[$key] = $pp;
            $property_value = PropertySelectiveValue::find()
                ->select(['value', 'id'])
                ->andWhere(['property_id' => $pp['id']])
                ->orderBy('value    asc')
                ->asArray()
                ->all();
            $result[$key]['values'] = $property_value;
        }
        Yii::$app->response->format = Yii::$app->response::FORMAT_JSON;
        return [
            'data' => [
                'property' => $result
            ]
        ];
    }

    public function actionGetPropertyValue($propertyId)
    {
        $shopId = Yii::$app->shop->getId();

        $property_value = PropertyName::find()
            ->select(['value', 'id' => PropertySelectiveValue::tableName() . '.id'])
            ->innerJoinWith('propertySelectiveValues')
            ->andWhere([PropertyName::tableName() . '.id' => $propertyId])
            ->andWhere(['shop_id' => $shopId])
            ->andWhere(['type' => PropertyName::TYPE_SELECTIVE])
            ->orderBy('value    asc')
            ->all();
        Yii::$app->response->format = Yii::$app->response::FORMAT_JSON;
        return [
            'data' => [
                'property_value' => $property_value
            ]
        ];
    }

    public function actionGetShopColor($q = "", $id = null)
    {
        $colorProperty = PropertyName::find()
            ->select([
                PropertyColorValue::tableName() . '.id',
                PropertyColorValue::tableName() . '.value',
                'text' => PropertyColorValue::tableName() . '.value',
                PropertyColorValue::tableName() . '.code',
            ])
            ->innerJoin(CategoryProperty::tableName(), CategoryProperty::tableName() . ".property_id = " . PropertyName::tableName() . '.id')
            ->innerJoin(PropertyColorValue::tableName(), PropertyColorValue::tableName() . ".property_id = " . PropertyName::tableName() . '.id')
            ->where(['type' => PropertyName::TYPE_COLOR])
            ->andWhere(['in', 'shop_id', [1, Yii::$app->shop->getId()]])
            ->andWhere(['in', 'category_id', array_keys(Yii::$app->shop->getShopCategory())]);

        if (!empty($id)) {
            $colorProperty->andWhere([PropertyColorValue::tableName() . '.id' => $id]);
        }
        $colorProperty = $colorProperty
            ->asArray()
            ->all();

        Yii::$app->response->format = Yii::$app->response::FORMAT_JSON;
        return [
            'results' => $colorProperty
        ];
    }

    public function actionGetShopProduct($q = null, $id = null)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = ['results' => ['id' => '', 'text' => '']];
        if ($id > 0) {
            $out['results'] = ['id' => $id, 'text' => Product::findOne($id)->name];
        }
        $product = Product::find()
            ->select(['id', 'name', 'text' => 'name'])
            ->andWhere(['like', 'name', "%" . $q . "%", false])
            ->orWhere(['id' => $q])
            ->orderBy('name asc')
            ->limit(20)
            ->asArray()
            ->all();
//        ->createCommand()->getRawSql();
        return [
            'results' => $product
        ];
    }

    public function actionGetShopUser($q = null, $id = null)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = ['results' => ['id' => '', 'text' => '']];
        if ($id > 0) {
            $out['results'] = ['id' => $id, 'text' => Product::findOne($id)->name];
        }
        $product = User::find()
            ->select(['id', 'name', 'text' => 'name'])
            ->andWhere(['like', 'name', "%" . $q . "%", false])
            ->orWhere(['id' => $q])
            ->orderBy('name asc')
            ->limit(20)
            ->asArray()
            ->all();
//        ->createCommand()->getRawSql();
        return [
            'results' => $product
        ];
    }


    public function actionGetCity($q = null, $id = null)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = ['results' => ['id' => '', 'text' => '']];
        if ($id > 0) {
            $out['results'] = ['id' => $id, 'text' => City::findOne($id)->name];
        }
        $city = City::find()
            ->select(['id', 'name', 'text' => 'name'])
            ->andWhere(['like', 'name', "%" . $q . "%", false])
            ->orWhere(['id' => $q])
            ->orderBy('name asc')
            ->limit(20)
            ->asArray()
            ->all();
        return [
            'results' => $city
        ];

    }
}