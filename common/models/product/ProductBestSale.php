<?php

namespace common\models\product;

use Yii;

/**
 * This is the model class for table "product_best_sale".
 *
 * @property int $id
 * @property int|null $product_id
 * @property int|null $order
 *
 * @property Product $product
 */
class ProductBestSale extends \yii\db\ActiveRecord
{
    public $products;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_best_sale';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product_id', 'order'], 'integer'],
            [['products'], 'safe'],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'product_id' => 'شناسه محصول',
            'order' => 'ترتیب',
            'products' => 'محصولات',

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
}
