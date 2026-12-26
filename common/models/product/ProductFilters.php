<?php

namespace common\models\product;

use Yii;

/**
 * This is the model class for table "product_filters".
 *
 * @property int $id
 * @property string|null $title
 *
 * @property ProductFiltersProperty[] $properties
 */
class ProductFilters extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_filters';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
        ];
    }

    /**
     * Gets query for [[ProductFiltersProperties]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProperties()
    {
        return $this->hasMany(ProductFiltersProperty::className(), ['filter_id' => 'id']);
    }
}
