<?php

namespace common\models\property;

use common\models\Main;
use common\models\product\Product;
use Yii;

/**
 * This is the model class for table "property_text_value".
 *
 * @property int $ id
 * @property int|null $property_id
 * @property string|null $value
 * @property int|null $product_id
 *
 * @property Product $product
 * @property PropertyName $propertyName
 */
class PropertyTextValue extends Main
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'property_text_value';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['property_id', 'product_id'], 'integer'],
            [['value'], 'string'],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product_id' => 'id']],
            [['property_id'], 'exist', 'skipOnError' => true, 'targetClass' => PropertyName::className(), 'targetAttribute' => ['property_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            ' id' => 'Id',
            'property_id' => 'Property Name ID',
            'value' => 'Value',
            'product_id' => 'Product ID',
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
     * Gets query for [[PropertyName]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPropertyName()
    {
        return $this->hasOne(PropertyName::className(), ['id' => 'property_id']);
    }
}
