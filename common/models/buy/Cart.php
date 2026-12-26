<?php

namespace common\models\buy;

use Yii;
use common\models\product\Product;

/**
 * This is the model class for table "cart".
 *
 * @property int $id
 * @property int|null $count
 * @property int|null $product_id
 * @property int|null $price
 * @property int|null $factor_id
 * @property int|null $discounted_price
 * @property string|null $items
 *
 * @property Factor $factor
 * @property Product $product
 */
class Cart extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cart';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['count', 'product_id', 'price', 'factor_id' , 'discounted_price'], 'integer'],
            ['items' , 'string'],
            [['factor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Factor::className(), 'targetAttribute' => ['factor_id' => 'id']],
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
            'count' => 'تعداد',
            'product_id' => 'شناسه محصول',
            'price' => 'قیمت',
            'discounted_price' => 'قیمت با تخفیف',
            'factor_id' => 'شماره فاکتور',
            'items' => 'مشخصات'
        ];
    }

    /**
     * Gets query for [[Factor]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFactor()
    {
        return $this->hasOne(Factor::className(), ['id' => 'factor_id']);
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
