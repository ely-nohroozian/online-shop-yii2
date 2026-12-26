<?php

namespace common\models\product;

/**
 * This is the ActiveQuery class for [[ProductNames]].
 *
 * @see ProductNames
 */
class ProductNamesQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return ProductNames[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return ProductNames|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
