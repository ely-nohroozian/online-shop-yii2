<?php

namespace api\v1\controllers;

use common\components\ReturnStatus;
use common\components\shop\Credit;
use common\components\shop\ProductComponent;
use common\components\shop\RelatedProduct;
use common\models\Category;
use common\models\general\Banner;
use common\models\general\File;
use common\models\general\Slider;
use common\models\general\SliderItems;
use common\models\product\ProductSearch;
use common\settings\shop\Category as CategorySetting;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\Html;
use yii\web\JsExpression;


class CategoryController extends MainController
{

    public function actionList(){
        $masterCategory = CategorySetting::getConfig('main_category');

        $data = [];
        $categories = Category::find()
            ->where(['status' => Category::STATUS_ACTIVATE])
            ->andWhere([ 'parent_id'=> $masterCategory])
            ->all();
        if (empty($categories)) {
            return ReturnStatus::success();
        }
        $data =[];
        foreach ($categories as $category){
            $data[$category->id] = [];
            $productSearch = new ProductSearch();
            $dp = $productSearch->search(['ProductSearch' => [
                'category_id' => $category->id,
                'sort' => ProductSearch::SORT_BESTSALE,
            ]]);
            $dp->pagination->pageSize = 10;
            foreach ($dp->getModels() as $model){
                $product = new ProductComponent($model);
                $data[$category->id][] = $product->getSummary();
            }
        }
        return ReturnStatus::success($data);

    }

    public function actionSpecial(){
        $specialCategory = CategorySetting::getConfig('special_category');

        $data = [];
        $categories = Category::find()
            ->andWhere([ 'parent_id'=> $specialCategory])
            ->all();

        if (empty($categories)) {
            return ReturnStatus::success();
        }

        foreach ($categories as $category){
            $data[] = [
                'id' => $category->id,
                'title' => $category->name,
                'icon' => "".$category->getIconUrl()
            ];
        }
        return ReturnStatus::success($data);
    }

    public function actionMain()
    {

        $masterCategory = CategorySetting::getConfig('main_category');

        $data = [];
        $categories = Category::find()
            ->andWhere([ 'parent_id'=> $masterCategory])
            ->all();


        if (empty($categories)) {
            return ReturnStatus::success();
        }

        foreach ($categories as $category){
            $subCategories = Category::find()
                ->andWhere([ 'parent_id'=> $category->id])
                ->all();

            $items = [];
            foreach ($subCategories as $subCategory){
                $items[] = [
                    'id' => $subCategory->id,
                    'title' => $subCategory->name,
                    'icon' => "".$subCategory->getIconUrl(),
                ];

            }
            $data[] = [
                'id' => $category->id,
                'title' => $category->name,
                'icon' => "".$category->getIconUrl(),
                'items' => $items,
            ];
        }


        return ReturnStatus::success($data);
    }


    public static function getChild($parent_id){
        $data =[];
        $categories = Category::find()
            ->andWhere([ 'parent_id'=> $parent_id])
            ->orderBy('name asc')
            ->all();

        foreach ($categories as $cat){
            $data[] =[
                'id' => $cat->id,
                'title' => $cat->name,
                'child' => self::getChild($cat->id),
            ];
        }
        return $data;
    }


    public function actionTopcategory(){
        $related = new RelatedProduct(rand(200,210));
        $products = $related->getOtherBuys();
        $products2 = $related->byRelatedModel();
        $child = [];
        foreach ($products as $record) {
            $productComponent = new ProductComponent($record);
            $child[] = $productComponent->getSummary();
        }

        $data = [];
        $data[] =[
            'url' => 'filter:1',
            'title' => 'پیشنهادی',
            'child' => $child,
        ];

        $child = [];
        foreach ($products2 as $record) {
            $productComponent = new ProductComponent($record);
            $child[] = $productComponent->getSummary();
        }
        $data[] =[
            'url' => 'filter:1',
            'title' => 'تاریخ نزدیک',
            'child' => $child,
        ];

        return ReturnStatus::success($data);

    }
}
