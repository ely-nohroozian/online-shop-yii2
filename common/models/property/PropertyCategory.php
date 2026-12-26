<?php

namespace common\models\property;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "property_category".
 *
 * @property int $id
 * @property string|null $name
 * @property int|null $shop_id
 * @property int|null $priority
 *
 * @property PropertyName[] $propertyNames
 */
class PropertyCategory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'property_category';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['shop_id', 'priority'], 'integer'],
            [['name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'name' => Yii::t('app', 'Name'),
            'shop_id' => Yii::t('app', 'Shop ID'),
            'priority' => Yii::t('app', 'Priority'),
        ];
    }

    /**
     * Gets query for [[PropertyNames]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPropertyNames()
    {
        return $this->hasMany(PropertyName::className(), ['category_id' => 'id']);
    }

}
