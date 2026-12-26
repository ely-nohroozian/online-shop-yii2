<?php


namespace common\components\shop;


use common\models\property\PropertyName;
use common\models\property\PropertySelectiveValue;
use common\models\shop\ShopFilters;

class FilterManager
{

    public function getProperties(){
        $result = PropertyName::find()
            ->select(['COUNT(*) AS cnt', PropertySelectiveValue::tableName().'.property_id', PropertyName::tableName().'.name AS name', ShopFilters::tableName().".id"])
            ->joinWith('propertySelectiveValues')
            ->leftJoin(ShopFilters::tableName(), ShopFilters::tableName().'.property_id = '.PropertySelectiveValue::tableName().".property_id")
            ->andWhere([PropertyName::tableName().'.shop_id' => \Yii::$app->shop->getId()])
            ->andWhere(['not', [PropertySelectiveValue::tableName().'.property_id' => null]])
            ->groupBy(PropertySelectiveValue::tableName().'.property_id')
            ->having('cnt > 1')
            ->asArray()
//            ->createCommand()->getRawSql()
            ->all()
        ;
        return $result;
    }
}