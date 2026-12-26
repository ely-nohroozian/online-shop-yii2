<?php

namespace common\models\product\package;

use Yii;
use common\models\product\ProductPackage;
use common\models\product\Product;
/**
 * This is the model class for table "product_package_product".
 *
 * @property int $id
 * @property int|null $package_id
 * @property int|null $product_id
 * @property string|null $description
 *
 * @property ProductPackage $package
 * @property Product $product
 */
class ProductPackageProduct extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_package_product';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['package_id', 'product_id'], 'integer'],
            [['description'], 'string'],
            [['package_id'], 'exist', 'skipOnError' => true, 'targetClass' => ProductPackage::className(), 'targetAttribute' => ['package_id' => 'id']],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'package_id' => Yii::t('app', 'Package ID'),
            'product_id' => Yii::t('app', 'Product ID'),
            'description' => Yii::t('app', 'Description'),
        ];
    }

    /**
     * Gets query for [[Package]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPackage()
    {
        return $this->hasOne(ProductPackage::className(), ['id' => 'package_id']);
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
