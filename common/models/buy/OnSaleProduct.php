<?php

namespace common\models\buy;

use Yii;
use common\models\product\Product;

/**
 * This is the model class for table "on_sale_product".
 *
 * @property int $id
 * @property int|null $product_id
 * @property int|null $on_sale_id
 *
 * @property Product $product
 * @property OnSale $onSale
 */
class OnSaleProduct extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'on_sale_product';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product_id', 'on_sale_id'], 'integer'],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product_id' => 'id']],
            [['on_sale_id'], 'exist', 'skipOnError' => true, 'targetClass' => OnSale::className(), 'targetAttribute' => ['on_sale_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'product_id' => 'Product ID',
            'on_sale_id' => 'On Sale ID',
        ];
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

    /**
     * Gets query for [[OnSale]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOnSale()
    {
        return $this->hasOne(OnSale::className(), ['id' => 'on_sale_id']);
    }
}
