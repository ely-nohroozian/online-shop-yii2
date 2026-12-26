<?php

namespace common\models;

use common\models\property\PropertyName;
use Yii;

/**
 * This is the model class for table "category_propertiy".
 *
 * @property int $id
 * @property int|null $category_id
 * @property int|null $property_id
 * @property Category $category
 * @property PropertyName $propertyName
 */
class CategoryProperty extends Main
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'category_property';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['category_id', 'property_id'], 'integer'],
            ['category_id','unique', 'targetAttribute' => ['category_id', 'property_id']],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::className(), 'targetAttribute' => ['category_id' => 'id']],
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
            'category_id' => 'دسته بندی',
            'property_id' => 'ویژگی',
        ];
    }

    /**
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Category::className(), ['id' => 'category_id']);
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
