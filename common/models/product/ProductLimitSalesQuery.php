<?php

namespace common\models\product;

/**
 * This is the ActiveQuery class for [[ProductLimitSales]].
 *
 * @see ProductLimitSales
 */
class ProductLimitSalesQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return ProductLimitSales[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return ProductLimitSales|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    public function hasProduct(Product  $product){
        $cats = [];
        foreach ($product->getCategory_id() as $item){
            $cats[] = 'JSON_CONTAINS(category,"'.$item.'", "$")';
        }
        return $this->andWhere(array_merge(['or',
            'JSON_CONTAINS(products,"'.$product->id.'", "$")',
            ], $cats));
    }

    public function hasCategory($category_id){
        return $this->andWhere('JSON_CONTAINS(category,"'.$category_id.'", "$");');
    }


}
