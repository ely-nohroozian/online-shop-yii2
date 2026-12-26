<?php

namespace api\v1\controllers;

use common\components\ReturnStatus;
use common\components\shop\BascketComponent;
use common\components\shop\ProductComparison;
use common\components\shop\ProductComponent;
use common\components\shop\RelatedProduct;
use common\models\buy\OnSale;
use common\models\Category;
use common\models\product\Product;
use common\models\product\ProductFilters;
use common\models\product\ProductSearch;
use common\models\property\PropertyName;
use common\models\property\PropertySelectiveValue;
use common\settings\shop\Category as CategorySetting;
use common\settings\shop\Product as ProductSetting;
use Yii;
use yii\data\ActiveDataProvider;


class ProductController extends MainController
{

    public function actionBestSale($page = 1, $perPage = 10)
    {

        $product = new ProductSearch();
        $dp = $product->search(['ProductSearch' =>
            ['sort' => ProductSearch::SORT_BESTSALE,]
        ]);
        $dp->pagination->pageSize = $perPage;
        $dp->pagination->page = $page - 1;
        $result = [];
        foreach ($dp->getModels() as $model) {
            $product = new ProductComponent($model);
            $result[] = $product->getSummary();
        }
        return ReturnStatus::success($result);

    }


    public function actionBestScore($page = 1, $perPage = 10)
    {

        $product = new ProductSearch();
        $dp = $product->search(['ProductSearch' =>
            ['sort' => ProductSearch::SORT_BESTSCORE,]
        ]);
        $dp->pagination->pageSize = $perPage;
        $dp->pagination->page = $page - 1;
        return ReturnStatus::success($dp->getModels());

    }

    public function actionOnSaleList()
    {
        $items = new ActiveDataProvider([
            'query' => OnSale::find()
                ->where(['>=', 'expired_at', time()])
                ->andWhere(['<=', 'started_at', time()])
                ->andWhere(['status' => OnSale::STATUS_ACTIVATE])
        ]);

        return ReturnStatus::success($items->getModels());
    }

    public function actionOnSaleDetail($id = 0)
    {
        $page = Yii::$app->request->get('page');
        $perPage = Yii::$app->request->get('perPage');
        $id = Yii::$app->request->get('id', 0);

        if ($id == 0) {
            $onsale = OnSale::find()
                ->where(['>=', 'expired_at', time()])
                ->andWhere(['<=', 'started_at', time()])
                ->andWhere(['status' => OnSale::STATUS_ACTIVATE])
                ->orderBy('started_at asc')
                ->one();

            if (!empty($onsale)) {
                $id = $onsale->id;
            } else {
                return ReturnStatus::failed(0, "هیچ فروش ویژه ای فعال نمی باشد ");
            }

        } else {
            $onsale = OnSale::find()
                ->andWhere(['id' => $id])
                ->one();
        }


        $items = new ActiveDataProvider([
            'query' => Product::find()
                ->onSaleItems($id)
                ->limit($perPage)
                ->offset($page * $perPage),
            'pagination' => [
                'page' => $page,
                'pageSize' => !$perPage ? '6' : $perPage],
        ]);

        if ($items->totalCount > 0) {
            $result = [
                'started_at' => $onsale->started_at,
                'expired_at' => (86400) - date("H")*60*60 + (date("i"))*60 + (date("s")) //(1440) - date("H")*60 + (date("i")) ,//$onsale->expired_at,
            ];
            foreach ($items->getModels() as $model) {
                $product = new ProductComponent($model);
                $summery = $product->getSummary();
                $summery['onsale_expiredate'] = $onsale->expired_at - $onsale->started_at;
                $timestamp = time();
                $end_of_day = strtotime("tomorrow", $timestamp) - 1;

                $summery['onsale_expiredate'] = min ($end_of_day - $timestamp, $summery['onsale_expiredate']);
                $result['items'][] =$summery;
            }
            return ReturnStatus::success($result);
        } else {
            return ReturnStatus::failed(ReturnStatus::NOT_FOUND);
        }

    }


    public function actionDetail($id)
    {
        $product = Product::findOne(['id' => $id, 'status' => Product::STATUS_ACTIVATE]);
        if (empty($product)) {
            return ReturnStatus::failed(ReturnStatus::NOT_FOUND);
        }
        $proComponent = new ProductComponent($product);
        $carts = BascketComponent::showBascket();
        $basketCount = 0;
        if(is_array($carts)){
            foreach ($carts as $cart){
                if($cart->product->id == $id){
                    $basketCount = $cart->count;
                }
            }
        }

        $productInfo = $proComponent->toArray();

        return ReturnStatus::success(array_merge($productInfo, [
            'basket_count' => $basketCount
        ]));
    }


    public function actionList($page = 1)
    {
        $page--;
        $params = Yii::$app->request->post();
        $searchModel = new ProductSearch();
        $params = ['ProductSearch' => $params];
        $params['ProductSearch']['shop_id'] = yii::$app->shop->getId();
        $dataProvider = $searchModel->search($params);
        $dataProvider->pagination->page = $page;

        $data = [];
        $filterResult  = [];
        if(isset($params['ProductSearch']['filter_id'])){
            $filters = ProductFilters::findOne($params['ProductSearch']['filter_id']);

            if(!empty($filters)){
                foreach ($filters->properties as $property){
                    $filterResult[] = [
                        'property_id' => $property->property_id,
                        'property_name' => "property_".$property->property_id,
                        'value' => explode(",", $property->property_value       ),
                    ];
                }
            }
        }

        $data['filter'] = $filterResult;
        $data['list'] = [];
        foreach ($dataProvider->getModels() as $model) {
            $prodct = new ProductComponent($model);
            $data['list'][] = $prodct->getSummary();
        }

        return ReturnStatus::success($data);


    }

    public function actionFilters()
    {
        $sorts = [];
        foreach (ProductSearch::getSorts() as $key => $value) {
            $sorts[] = [
                'id' => $key,
                'title' => $value
            ];
        }
        return [
            'properties' => $this->getFilterProperties(),
            'categories' => $this->getFilterCategories(),
            'sorts' => $sorts
        ];

    }

    public function getFilterProperties()
    {
        $propertyList = [
             [
                'title' => 'موضوع',
                'name' => 'name',
                'type' => 'text',
            ],
            [
                'title' => 'مبلغ',
                'name' => 'price',
                "type" => "range",
                "value" => [0, 1000000],
            ],
            [
                'title' => 'موجود',
                'name' => 'exist',
                "type" => "boolean",
            ],

        ];
        // DynamicFilter
        $activeProperties = ProductSetting::getConfig('active_filter');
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
        return $propertyList;
    }

    public function getFilterCategories()
    {
        $masterCategory = CategorySetting::getConfig('main_category');
        return CategoryController::getChild($masterCategory);
    }

    public function actionRelated($id)
    {
        $related = new RelatedProduct($id);
        $products = $related->byRelatedModel();
        if(empty($products)){
            $products = $related->byCategory();
        }
        $data = [];
        foreach ($products as $record) {
            $productComponent = new ProductComponent($record);
            $data[] = $productComponent->getSummary();
        }
        return ReturnStatus::success($data);
    }

    public function actionSimilarBuy($id)
    {
        $related = new RelatedProduct($id);
        $products = $related->getOtherBuys();
        $data = [];
        foreach ($products as $record) {
            $productComponent = new ProductComponent($record);
            $data[] = $productComponent->getSummary();
        }
        return ReturnStatus::success($data);
    }
}
