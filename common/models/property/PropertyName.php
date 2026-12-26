<?php

namespace common\models\property;

use common\models\Main;
use common\models\shop\Shop;
use Yii;

/**
 * This is the model class for table "property_name".
 *
 * @property int $id
 * @property string|null $name
 * @property int|null $type 1 : selective  (color) 0 :text (desc)  2 : color
 * @property int|null $shop_id default 0 us
 *
 * @property ProductPropertyAssign[] $productPropertyAssigns
 * @property PropertyColorValue[] $propertyColorValues
 * @property Shop $shop
 * @property PropertySelectiveValue[] $propertySelectiveValues
 * @property PropertyTextValue[] $propertyTextValues
 */
class PropertyName extends Main
{
    const TYPE_SELECTIVE = 1;
    const TYPE_TEXT = 2;
    const TYPE_COLOR = 3;
    const TYPE_SELECTIVE_VARIANT = 4;


    const PROPERTY_COLOR_ID = 5;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'property_name';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type', 'shop_id', 'parent_id'], 'integer'],
            [['name'], 'string', 'max' => 255],
            [['shop_id'], 'exist', 'skipOnError' => true, 'targetClass' => Shop::className(), 'targetAttribute' => ['shop_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'نام ویژگی',
            'type' => 'نوع',
            'parent_id' => 'گروه',
            'shop_id' => 'شناسه فروشگاه',
        ];
    }

    /**
     * Gets query for [[ProductPropertyAssigns]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductPropertyAssigns()
    {
        return $this->hasMany(ProductPropertyAssign::className(), ['property_id' => 'id']);
    }

    /**
     * Gets query for [[PropertyColorValues]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPropertyColorValues()
    {
        return $this->hasMany(PropertyColorValue::className(), ['property_id' => 'id']);
    }

    /**
     * Gets query for [[Shop]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getShop()
    {
        return $this->hasOne(Shop::className(), ['id' => 'shop_id']);
    }

    /**
     * Gets query for [[PropertySelectiveValues]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPropertySelectiveValues()
    {
        return $this->hasMany(PropertySelectiveValue::className(), ['property_id' => 'id']);
    }

    /**
     * Gets query for [[PropertyTextValues]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPropertyTextValues()
    {
        return $this->hasMany(PropertyTextValue::className(), ['property_id' => 'id']);
    }

    public function getPropertiesType()
    {
        return [
            self::TYPE_SELECTIVE => 'ویژگی انتخابی',
            self::TYPE_SELECTIVE_VARIANT => 'ویژگی انتخابی ( تاثیر در قیمت)',
            self::TYPE_TEXT => 'ویژگی توضیحی',
        ];
    }

    public function getParent(){
        return $this->hasOne(PropertyCategory::className(), ['id' => 'parent_id']);

    }
}
