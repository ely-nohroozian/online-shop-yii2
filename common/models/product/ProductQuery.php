<?php

namespace common\models\product;

use common\models\buy\OnSale;
use common\models\buy\OnSaleProduct;
use common\models\property\ProductPropertyAssign;

/**
 * This is the ActiveQuery class for [[Product]].
 *
 * @see ProductComponent
 */
class ProductQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return Product[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return Product|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    public function isExist(){
        return $this->andWhere(['>','stock', '0']);
    }

    public function isStatus($status){
        return $this->andWhere(['status' => $status]);
    }

    public function isBestSale(){
        return $this->joinWith('bestSales')
            ->orderBy('order');
    }

    public function inCategory($category){
        $category = is_array($category)?$category:[$category];
        return $this->joinWith('categories')
            ->andWhere(['in', 'category_id', $category]);

    }

    public function isBestScore(){
        return $this->joinWith('bestScores')
            ->orderBy('score');
    }
    public function onSaleItems($id){
        $productIds = OnSaleProduct::find()->where(['on_sale_id' => $id])->asArray()->indexBy('product_id')->all();
        return $this->andWhere(['in' , 'id' , array_keys($productIds)]);
    }

    public function isOnSale(){
       return  $this->innerJoin(OnSaleProduct::tableName(), OnSaleProduct::tableName().'.product_id = '.Product::tableName().".id")
            ->innerJoin(OnSale::tableName(), OnSale::tableName().'.id='.OnSaleProduct::tableName().'.on_sale_id')
           ->andWhere(['<=', OnSale::tableName().'.started_at',  time()])
           ->andWhere(['>=', OnSale::tableName().'.expired_at',  time()])
           ->andWhere(['=', OnSale::tableName().'.status',  1]);
    }

    /**
     * @param array $propertyInfo ['proerty_id' => ['property_value_id]]
     */
    public function isProperty(array $propertyInfo){



        $propertyCondition = [];
        foreach ($propertyInfo as $proerty_id => $peropertyValue){
            $peropertyValue = array_filter($peropertyValue);
            $propertyCondition[] =
                'property_id = '.$proerty_id.' and  property_value_id ' .
                ((count($peropertyValue) > 1)?
                    ' in ('.implode(',', $peropertyValue).') ' :
                    ' = '.current($peropertyValue));
        }

        if(!empty($propertyCondition)){
            $finalConditon = "(".implode(') or (', $propertyCondition).")";
            $this->leftJoin(ProductPropertyAssign::tableName(), ProductPropertyAssign::tableName().'.product_id = '.Product::tableName().'.id');
            $this->andWhere("(".$finalConditon.")");
        }
        return $this;
    }

}