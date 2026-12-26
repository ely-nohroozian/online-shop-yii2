<?php

namespace common\models\product;

use Yii;

/**
 * This is the model class for table "wholesale_products".
 *
 * @property int $id
 * @property int|null $parent_id
 * @property int|null $product_id
 * @property int $quantity
 *
 * @property Wholesale $parent
 * @property Product $product
 */
class WholesaleProduct extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'wholesale_products';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'parent_id', 'product_id'], 'integer'],
            [['id'], 'unique'],
            [['quantity'], 'string'],
            [['parent_id'], 'exist', 'skipOnError' => true, 'targetClass' => Wholesale::className(), 'targetAttribute' => ['parent_id' => 'id']],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'parent_id' => 'Parent ID',
            'product_id' => 'Product ID',
            'quantity' => 'Quantity',
        ];
    }

    /**
     * Gets query for [[Parent]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParent()
    {
        return $this->hasOne(Wholesale::className(), ['id' => 'parent_id']);
    }

    /**
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::className(), ['id' => 'product_id']);
    }
}
