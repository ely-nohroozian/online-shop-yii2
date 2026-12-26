<?php

namespace common\models\product;

use common\components\Access;
use common\components\chorkte\object\Product as ChortkeProduct;
use common\models\buy\OnSale;
use \common\settings\shop\Product as ProductSetting;
use Intervention\Image\ImageManager;
use \Intervention\Image\ImageManagerStatic;
use common\components\FileManager;
use common\models\Category;
use common\models\general\Collection;
use common\models\general\File;
use common\models\Main;
use common\models\property\ProductPropertyAssign;
use common\models\property\PropertyTextValue;
use common\models\shop\Shop;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\Query;
use yii\web\UploadedFile;

/**
 * This is the model class for table "product".
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $second_name
 * @property int|null $image_id
 * @property int $shop_id
 * @property int $category_id
 * @property int|null $collection_id
 * @property int|null $score
 * @property int $created_at
 * @property int|null $visit_count
 * @property int|null $status
 * @property int|null $price
 * @property int|null $stock
 * @property string|null $description
 * @property string|null $short_description
 * @property string|null $code
 *
 * @property File $image
 * @property Category $category
 * @property Collection $collection
 * @property Shop $shop
 * @property ProductPropertyAssign[] $productPropertyAssigns
 * @property PropertyTextValue[] $propertyTextValues
 * @property ProductChargeable $chargeable
 */
class Product extends Main
{

    const SCENARIO_INSTAGRAM_IMPORT = 'instagram_import';

    public $images;
    public $category_id;

    public $selectiveProperties;
    public $textProperties;
    public $colorProperties;

    public $is_history;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['image_id', 'shop_id',  'collection_id', 'score', 'created_at', 'visit_count', 'status', 'price', 'stock'], 'integer'],
            [['shop_id', 'category_id', 'created_at', 'price', 'stock', 'name'], 'required', 'on' => self::SCENARIO_DEFAULT],
            [['shop_id', 'name'], 'required', 'on' => self::SCENARIO_INSTAGRAM_IMPORT],
            [['short_description', 'description'], 'string'],
            [['name', 'second_name', 'code'], 'string', 'max' => 255],
            [['image_id'], 'exist', 'skipOnError' => true, 'targetClass' => File::className(), 'targetAttribute' => ['image_id' => 'id']],
            //[['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::className(), 'targetAttribute' => ['category_id' => 'id']],
            [['category_id'], 'safe'],
            [['collection_id'], 'exist', 'skipOnError' => true, 'targetClass' => Collection::className(), 'targetAttribute' => ['collection_id' => 'id']],
            [['shop_id'], 'exist', 'skipOnError' => true, 'targetClass' => Shop::className(), 'targetAttribute' => ['shop_id' => 'id']],
            [['is_history'], 'safe'],

        ];
    }

    public function getCategory_id(){
        return array_keys(ProductCategories::find()->andWhere(['product_id' => $this->id])->indexBy('category_id')->all());
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'عنوان محصول',
            'second_name' => 'نام دوم',
            'image_id' => 'عکس پیش فرض',
            'shop_id' => 'فروشگاه',
            'category_id' => 'دسته بندی',
            'collection_id' => 'آلبوم',
            'score' => 'امتیاز کاربران',
            'created_at' => 'تاریخ ایجاد',
            'visit_count' => 'تعداد بازدید',
            'status' => 'وضعیت',
            'price' => 'قیمت',
            'stock' => 'موجودی',
            'description' => 'توضیحات',
            'short_description' => 'توضیحات مختصر',
            'code' => 'کدمحصول',
            'selectiveProperties' => 'ویژگی های انتخابی',
            'colorProperties' => 'رنگ',
            'images' => 'تصاویر',
            'defaultImage' => 'تصویر',

        ];
    }

    /**
     * Gets query for [[Image]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getImage()
    {
        return $this->hasOne(File::className(), ['id' => 'image_id']);
    }

    public function getGallery()
    {
        $collection = $this->collection;
        if (!empty($collection)) {
            return $this->collection->files;
        }
        return [];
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
     * Gets query for [[Collection]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCollection()
    {
        return $this->hasOne(Collection::className(), ['id' => 'collection_id']);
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
     * Gets query for [[ProductPropertyAssigns]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductPropertyAssigns()
    {
        return $this->hasMany(ProductPropertyAssign::className(), ['product_id' => 'id']);
    }



    /**
     * Gets query for [[ProductPropertyAssigns]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getComments()
    {
        return $this->hasMany(ProductComments::className(), ['product_id' => 'id']);
    }

    /**
     * Gets query for [[ProductPropertyAssigns]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getQuestions()
    {
        return $this->hasMany(ProductQuestions::className(), ['product_id' => 'id']);
    }

    /**
     * Gets query for [[ProductPropertyAssigns]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategories()
    {
        return $this->hasMany(ProductCategories::className(), ['product_id' => 'id']);
    }

    /**
     * Gets query for [[PropertyTextValues]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPropertyTextValues()
    {
        return $this->hasMany(PropertyTextValue::className(), ['product_id' => 'id']);
    }

    public function getDefaultImage()
    {
        return FileManager::showDefaultProductImage($this);
        $base = FileManager::getBaseUrl(FileManager::$SECTION_PRODUCT);
        if ($this->image) {
            return $base . $this->collection_id . "/" . $this->image->id . ".jpg";
        }
        return "";
    }

    public function getImageGallery()
    {
        return FileManager::getImageGallery($this);
    }

    /**
     * Gets query for [[ProductPropertyAssigns]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRelated()
    {
        return $this->hasMany(ProductRelated::className(), ['product_id' => 'id']);
    }

    /**
     * Gets query for [[ProductPropertyAssigns]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOtherNames()
    {
        return $this->hasMany(ProductNames::className(), ['product_id' => 'id']);
    }


    public function getChargeable(){
        return $this->hasOne(ProductChargeable::className(), ['product_id' => 'id']);
    }




    public static function find()
    {
        return new ProductQuery(get_called_class());
    }



    public function afterSave($insert, $changedAttributes)
    {


        try{
            ProductCategories::deleteAll(['product_id' => $this->id]);
            if(!is_array($this->category_id)){
                $this->category_id = [$this->category_id];
            }
            foreach ($this->category_id as $cat_id){
                if(!empty($cat_id) && is_numeric($cat_id)){
                    $productCategory = new ProductCategories();
                    $productCategory->product_id = $this->id;
                    $productCategory->category_id = $cat_id;
                    $productCategory->save();
                }
            }

        }catch (\Exception $e){
            var_dump($e->getMessage());
            die;
        }

        $collection = $this->collection;

        // Upload Gallery
        $images = UploadedFile::getInstances($this, 'images');
        $photos = FileManager::uploadMultipleFile($images, $collection->id);
        // Set watermark
        $watermark = ProductSetting::getConfig('watermark');




        if (!empty($watermark)) {
            $watermark_opacity = ProductSetting::getConfig('watermark_opacity');
            $watermark_opacity = empty(!$watermark_opacity)?$watermark_opacity:50;
            $watermark_position = ProductSetting::getConfig('watermark_position');
            $watermarkImage = FileManager::getFilePath($watermark);

            if(!empty($watermarkImage)){
                $watermarkOpacity = new ImageManager(array('driver' => 'gd'));
//                $file = $watermarkOpacity->make($watermarkImage);
//                $file->opacity($watermark_opacity);
//                $watermarkOpacity = ImageManagerStatic::make($watermarkImage);
//                $watermarkOpacity->opacity($watermark_opacity);
//                var_dump($watermarkImage, $watermark_opacity);die;

//                ->opacity();
                foreach ($photos as $photo) {
                    $fileModel = File::findOne($photo);
                    $imageFile = FileManager::getFilePath($fileModel);
//                    $img = new ImageManager(array('driver' => 'gd'));
//                    $img->make($imageFile);
                    if(file_exists($imageFile)){
                        $img = ImageManagerStatic::make($imageFile);
                        $ovarlay = ImageManagerStatic::make($watermarkImage)->opacity($watermark_opacity);
                        $img->insert($ovarlay, !empty($watermark_position)?$watermark_position:'center');
                        $watermarkFileName = dirname($imageFile) . DIRECTORY_SEPARATOR . "watermark_" . basename($photo) . "." . pathinfo($imageFile)['extension'];
                        $img->save($watermarkFileName);
                    }
                }
            }

        }




        if (empty($this->image_id)) {
            $defaultImage = (!empty($photos) ? current($photos) : null);
            if($defaultImage){
                $sql = "update ".self::tableName()." set `image_id` = ".$defaultImage." where id = ".$this->id;
                (Yii::$app->getDb())->createCommand($sql)->execute();
            }
        }else{
            $defaultImageExist = File::findOne($this->image_id);
            $filePath = FileManager::getFilePath($defaultImageExist);
            if(empty($filePath)){
                $defaultImage = 0;
                if(count($photos)){
                    $defaultImage = current($photos);
                    $sql = "update ".self::tableName()." set `image_id` = ".$defaultImage." where id = ".$this->id;
                    (Yii::$app->getDb())->createCommand($sql)->execute();
                }
            }

        }

        $this->updateAPI();

        parent::afterSave($insert, $changedAttributes); // TODO: Change the autogenerated stub
    }

    public function updateAPI(){

        try {
            //if($this->isNewRecord)
            {
                $chortke = new ChortkeProduct($this->name, $this->id);
                $chortke->setSellPrice($this->price);
                $chortke->CreateOrUpdate();
            }
        }catch (\Exception $exception){
            Yii::error('Exception: ' . $exception->getMessage(), 'model\chortke');
        }

    }

    public function save($runValidation = true, $attributeNames = null)
    {
        $groups = array_keys(Access::getUserGroups());
        $productTemp = ProductTemp::findOne(['id' => $this->id]);
        if(!$this->isNewRecord && !in_array(1, $groups))
        {

            if($this->getOldAttribute('price') != $this->price)
            {

                if(empty($productTemp)){
                    $productTemp = new ProductTemp();
                }
                foreach ($this->getAttributes() as $f => $attr){
                    $productTemp->$f = $attr;
                }
                $productTemp->save();

                $this->price = $this->getOldAttribute('price');
            }
        }else{
            if(!empty($productTemp)){
                $productTemp->delete();
            }
        }

        return parent::save($runValidation, $attributeNames); // TODO: Change the autogenerated stub
    }

    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            $this->created_at = time();
        } else {
            if ((boolean)$this->is_history) {
                $current = self::findOne(['id' => $this->id]);
                $h = new ProductPriceHistory();
                $h->product_id = $this->id;
                $h->price = $current->price;
                $h->save();
            }
        }

        //Save Image and defualt image for product
        if (empty($this->collection_id)) {
            $collection = new Collection();
            $collection->name = $this->name;
            $collection->created_at = time();
            $collection->save();
            $this->collection_id = $collection->id;
        }


        return parent::beforeSave($insert); // TODO: Change the autogenerated stub
    }

    public function deleteImages()
    {
        $gallery = FileManager::getImageGallery($this, true);
        foreach ($gallery as $img) {
            @unlink($img);
        }
    }

    public function getBestSales()
    {
        return $this->hasMany(ProductBestSale::className(), ['product_id' => 'id']);
    }

    public function getBestScores()
    {
        return $this->hasMany(ProductBestScore::className(), ['product_id' => 'id']);
    }

    public function beforeDelete()
    {
        $this->deleteImages();
        return parent::beforeDelete(); // TODO: Change the autogenerated stub
    }

    public function boxResult($items)
    {
        $data = [];
        foreach ($items as $item) {
            $data[] = [
                'id' => $item->id,
                'name' => $item->name,
                'image' => $this->defaultImage,
                'price' => $item->price
            ];
        }

        return $data;

    }


    public function isOnSale(){
        $one = OnSale::find()
            ->innerJoinWith('onSaleProducts')
            ->andWhere(['>=', 'expired_at', time()])
            ->andWhere(['<=', 'started_at', time()])
            ->andWhere(['status' => OnSale::STATUS_ACTIVATE])
            ->andWhere(['product_id' => $this->id])
            ->one();
        return (empty($one)?false:$one);
    }

}
