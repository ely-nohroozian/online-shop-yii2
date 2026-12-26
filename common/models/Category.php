<?php

namespace common\models;

use common\models\general\Collection;
use common\models\product\Product;
use Yii;

/**
 * This is the model class for table "category".
 *
 * @property int $id
 * @property string|null $name
 * @property int|null $parent_id
 * @property int|null $status
 * @property int|null $collection_id
 *
 * @property Product[] $products
 * @property ShopCategory[] $shopCategories
 * @property ShopCategory[] $parent
 * @property Collection $collection
 */
class Category extends Main
{
    public $icon;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'category';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['parent_id', 'status', 'collection_id'], 'integer'],
            [['name'], 'string', 'max' => 255],
            [['name'], 'required'],
            [['icon'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'نام دسته بندی',
            'parent_id' => 'دسته بندی اصلی',
            'status' => 'وضعیت',
            'icon' => 'آیکن',
        ];
    }


    /**
     * Gets query for [[Products]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProducts()
    {
        return $this->hasMany(Product::className(), ['category_id' => 'id']);
    }

    public function getParent()
    {
        $this->hasOne(Category::className(), ['id' => 'parent_id']);
    }

    /**
     * Gets query for [[ShopCategories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getShopCategories()
    {
        return $this->hasMany(ShopCategory::className(), ['category_id' => 'id']);
    }

    public function getChilds(){
        return self::find()->andWhere(['parent_id' => $this->id])->all();

    }

    static public function getChildsCategory($cats)
    {
        $childs = [];
        foreach ($cats as $cat) {
            $childs[] = $cat;
            $ids = Category::find()->select('id')->where(['parent_id' => $cat])->all();
            foreach ($ids as $id) {
                $childs[] = $id->id;
            }

        }
        return $childs;
    }

    public function getIconUrl($width = null, $height = null)
    {
        $collection = $this->collection;
        if(!empty($collection)){
            $files = $collection->files;
            if(!empty($files)){
                $file = current($files);
                return $file->getUrl([
                    'width' => $width,
                    'height' => $height,
                ]);
            }

        }

        return false;

        $catId = $this::findOne(['id' => $id])->id;
        $path = '../../media/category' . '/' . Yii::$app->shop->getId() . '/' . $catId . '/' . md5($id) . '.png';
        return $path;
    }

    /**
     * Gets query for [[Collection]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCollection()
    {
        return $this->hasOne(Collection::className(), ['id' => 'collection_id']);
    }


}
