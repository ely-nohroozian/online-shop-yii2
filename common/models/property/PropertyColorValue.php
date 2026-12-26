<?php

namespace common\models\property;

use common\models\Main;
use Yii;

/**
 * This is the model class for table "property_color_value".
 *
 * @property int $id
 * @property int|null $property_id
 * @property string|null $value
 * @property string|null $code
 *
 * @property PropertyName $propertyName
 */
class PropertyColorValue extends Main
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'property_color_value';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['property_id'], 'integer'],
            [['code' , 'value'], 'string', 'max' => 255],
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
            'property_id' => 'Property Name ID',
            'value' => 'Value',
            'code' => 'Code',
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
