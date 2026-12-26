<?php

namespace common\models\property;

use common\models\Main;
use Yii;

/**
 * This is the model class for table "property_new_price".
 *
 * @property int $id
 * @property int|null $property_assign_id
 * @property int|null $new_price
 *
 * @property ProductPropertyAssign $propertyAssign
 */
class PropertyAddedPrice extends Main
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_property_assign_added_price';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['property_assign_id', 'new_price'], 'integer'],
            [['property_assign_id'], 'exist', 'skipOnError' => true, 'targetClass' => ProductPropertyAssign::className(), 'targetAttribute' => ['property_assign_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'property_assign_id' => 'Property Assign ID',
            'new_price' => 'Added Price',
        ];
    }

    /**
     * Gets query for [[PropertyAssign]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPropertyAssign()
    {
        return $this->hasOne(ProductPropertyAssign::className(), ['id' => 'property_assign_id']);
    }
}
