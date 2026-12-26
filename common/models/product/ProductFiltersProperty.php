<?php

namespace common\models\product;

use common\models\property\PropertyName;
use Yii;

/**
 * This is the model class for table "product_filters_property".
 *
 * @property int $id
 * @property int|null $filter_id
 * @property int|null $property_id
 * @property string|null $property_value
 *
 * @property ProductFilters $filter
 * @property PropertyName $property
 */
class ProductFiltersProperty extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_filters_property';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['filter_id', 'property_id'], 'integer'],
            [['property_value'], 'string', 'max' => 255],
            [['filter_id'], 'exist', 'skipOnError' => true, 'targetClass' => ProductFilters::className(), 'targetAttribute' => ['filter_id' => 'id']],
            [['property_id'], 'exist', 'skipOnError' => true, 'targetClass' => PropertyName::className(), 'targetAttribute' => ['property_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'filter_id' => 'Filter ID',
            'property_id' => 'Property ID',
            'property_value' => 'Property Value',
        ];
    }

    /**
     * Gets query for [[Filter]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFilter()
    {
        return $this->hasOne(ProductFilters::className(), ['id' => 'filter_id']);
    }

    /**
     * Gets query for [[Property]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProperty()
    {
        return $this->hasOne(PropertyName::className(), ['id' => 'property_id']);
    }
}
