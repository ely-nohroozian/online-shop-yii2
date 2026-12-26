<?php

namespace common\models\shop;

use common\models\general\City;
use common\models\general\File;
use common\models\Main;
use common\models\product\Product;
use common\models\property\PropertyName;
use common\models\User;
use common\models\template\Template;
use Yii;

/**
 * This is the model class for table "shop".
 *
 * @property int $id
 * @property string|null $name
 * @property int|null $user_id
 * @property string|null $address
 * @property string|null $insta_link
 * @property string|null $telegram_link
 * @property string|null $phone
 * @property int|null $city_id
 * @property string|null $description
 * @property string|null $url
 * @property int|null $status
 * @property int|null $template_id
 *
 * @property File[] $files
 * @property Product[] $products
 * @property PropertyName[] $propertyNames
 * @property User $user
 * @property Template $template
 * @property ShopCategory[] $shopCategories
 */
class Shop extends Main
{
    public $province;
    public $categories;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'shop';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'city_id', 'status'], 'integer'],
            [['categories', 'user_id', 'template_id', 'city_id', 'province', 'status', 'name', 'address', 'phone' , 'url' , 'template_id'], 'required'],
            [['description'], 'string'],
            [['url'], 'unique'],
            [['name', 'address', 'insta_link', 'telegram_link', 'phone'], 'string', 'max' => 255],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['template_id'], 'exist', 'skipOnError' => true, 'targetClass' => Template::className(), 'targetAttribute' => ['template_id' => 'id']],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::className(), 'targetAttribute' => ['city_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'نام فروشگاه',
            'user_id' => 'کاربر',
            'address' => 'آدرس',
            'insta_link' => 'لینک اینستاگرام',
            'telegram_link' => 'لینک تلگرام',
            'phone' => 'شماره تماس',
            'city_id' => 'شهر',
            'province' => 'استان',
            'description' => 'توضیحات',
            'status' => 'وضعیت فروشگاه',
            'categories' => 'زمینه فعالیت فروشگاه',
            'template_id' => 'قالب',
            'url' => 'ادرس وبسایت'
        ];
    }

    /**
     * Gets query for [[Files]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFiles()
    {
        return $this->hasMany(File::className(), ['shop_id' => 'id']);
    }

    /**
     * Gets query for [[Products]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProducts()
    {
        return $this->hasMany(Product::className(), ['shop_id' => 'id']);
    }

    /**
     * Gets query for [[PropertyNames]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPropertyNames()
    {
        return $this->hasMany(PropertyName::className(), ['shop_id' => 'id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    public function getTemplate()
    {
        return $this->hasOne(Template::className(), ['id' => 'template_id']);
    }

    public function getCity()
    {
        return $this->hasOne(City::className(), ['id' => 'city_id']);
    }

    /**
     * Gets query for [[ShopCategories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getShopCategories()
    {
        return $this->hasMany(ShopCategory::className(), ['shop_id' => 'id']);
    }
}
