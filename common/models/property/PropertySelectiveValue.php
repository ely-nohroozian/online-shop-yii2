<?php

namespace common\models\property;

use common\models\Main;
use Yii;

/**
 * This is the model class for table "property_selective_value".
 *
 * @property int $id
 * @property int|null $property_id
 * @property string|null $value
 *
 * @property PropertyName $propertyName
 */
class PropertySelectiveValue extends Main
{
    /**
     * {@inheritdoc}
     *
     */
    public static function tableName()
    {
        return 'property_selective_value';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['property_id'], 'integer'],
            [['value'], 'string', 'max' => 255],
            [['property_id'], 'exist', 'skipOnError' => true, 'targetClass' => PropertyName::className(), 'targetAttribute' => ['property_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Id',
            'property_id' => 'نام ویژگی',
            'value' => 'مقدار',
        ];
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
