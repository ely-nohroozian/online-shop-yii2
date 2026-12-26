<?php

namespace common\components\shop;

use common\components\FileManager;
use common\components\wordpress\woocommerce\Product;
use common\models\buy\Cart;
use common\models\buy\Factor;
use common\models\buy\OnSale;
use common\models\general\File;
use \common\models\product\Product as ProductModel;
use common\models\product\ProductBookmark;
use common\models\product\ProductComments;
use common\models\product\ProductLimitSales;
use common\models\product\ProductQuestions;
use common\models\property\ProductPropertyAssignVariant;
use common\models\property\PropertyName;
use common\models\property\PropertySelectiveValue;
use common\models\user\UserFavorite;
use yii\data\ActiveDataProvider;
use Yii;
/**
 * Class ProductComponent
 * @package common\components\shop
 * @property PriceComponent $price
 */
class ProductComponent
{
    protected $_model;

    public function __construct(ProductModel $product)
    {
        $this->_model = $product;
    }


    public function __get($name)
    {
        $methods = get_class_methods($this);
        $return = null;
        if (in_array("get" . ucfirst($name), $methods)) {
            eval("\$return = \$this->get" . ucfirst($name) . "();");
            return $return;
//            var_dump("xxx");
        } else {
            if (!empty($this->_model->$name)) {
                return $this->_model->$name;
            }
            return null;
        }
    }

    public function getDetail()
    {

    }

    public function getImage($height = null)
    {
        if (!empty($this->_model->image_id)) {
            $path = FileManager::getFilePath(File::findOne($this->_model->image_id));
            if(file_exists($path)){
                return $this->getResizedImage($path, $height);
            }
            /**
             * remove watermark for resize image
             */
            //return $this->getResizedImage($this->_getWatermarkedImage($path), $height);
        }
        return $this->getResizedImage($this->_model->defaultImage, $height);
    }

    protected function getResizedImage($address , $height = null){
        $path = str_replace(FileManager::getBasePath(), "",$address);
        return FileManager::getResizedUrl($path, null, $height);
    }

    private function _getWatermarkedImage($image)
    {
        $dir = dirname($image);
        $fileName = basename($image);
        $waterMarkFile = ($dir . DIRECTORY_SEPARATOR . "watermark_" . $fileName);
        if (file_exists($waterMarkFile)) {
            $imageUrl = FileManager::getAbsoluteFromRelative($waterMarkFile);
        } else {
            $imageUrl = FileManager::getAbsoluteFromRelative($image);
        }
        return $imageUrl;
    }

    public function getGallery()
    {
        $gallery = FileManager::getImageGallery($this->_model, true);
        $images = [];
        foreach ($gallery as $image) {
            $images[] = $this->_getWatermarkedImage($image);
        }

        return $images;

    }

    /**
     * Get Product Property
     * @param null $id list of id property for special property
     * @return array
     */
    public function getProperty($id = null)
    {
        if (empty($id)) {
            $assign = $this->_model->productPropertyAssigns;
        } else {
            $assign = $this->_model->getProductPropertyAssigns()->andWhere(['in', 'property_id', $id])->all();
        }

        $productProperty = [];
        if (!empty($this->_model->productPropertyAssigns)) {
            foreach ($assign as $porperty) {
                $productProperty[$porperty->propertyName->name][] = [
                    'value_text' => $porperty->propertyValue->value,
                    'value_id' => $porperty->propertyValue->id,
                    'proeprty_id' => $porperty->propertyName->id,
                ];
            }
        }
        return $productProperty;
    }

    private function __getDiscountPrice(&$price)
    {
        $onSale = \common\models\product\Product::find()
            ->select(['discount_type', 'discount_amount'])
            ->isOnSale()
            ->andWhere([ProductModel::tableName() . '.id' => $this->_model->id])
            ->asArray()
            ->one();

        if (!empty($onSale)) {
            foreach ($price as $k => $pr) {
                if (OnSale::TYPE_FIXED == $onSale['discount_type']) {
                    $price[$k]['discount'] = $price[$k]['price'] * $onSale['discount_amount'] / 100;
                } elseif (OnSale::TYPE_PERCENT == $onSale['discount_type']) {
                    $price[$k]['discount'] = $price[$k]['price'] - $onSale['discount_amount'];
                }
                $price[$k]['final_price'] = $price[$k]['price'] - $price[$k]['discount'];
            }
        }
    }

    public function getDiscountedPrice()
    {
        $price = $this->getPrice();
        if(is_array($price)){
            $price = current($price);
            return (int) $price['price'] - (int) $price['final_price'];
        }
        return 0;
    }

    public function getDiscountedPercent()
    {

    }

    /**
     * @return array[]
     */
    public function getPrice($property = null)
    {


        if (!is_null($property)) {

            return $price = [
                'id' => 0,
                'final_price' => $this->_model->price,
                'price' => $this->_model->price,
                'off_percent' => rand(0, 5),
                'stock' => $this->_model->stock,
            ];

        }

        $onSale = $this->_model->isOnSale();

        if($onSale !== false){

            switch ($onSale->discount_type){
                case OnSale::TYPE_PERCENT:
                    $final = $this->_model->price - ($this->_model->price * $onSale->discount_amount)/100;
                    $percent = $onSale->discount_amount;
                    $price = [['id' => 0,
                        'final_price' => $final,
                        'price' => $this->_model->price,
                        'off_percent' => $percent,
                        'stock' => $this->_model->stock,
                    ]];
                    break;

                case OnSale::TYPE_FIXED:
                    $final = $this->_model->price - $onSale->discount_amount;
                    $percent = ( $final / $this->_model->price ) * 100;
                    $price = [['id' => 0,
                        'final_price' => $final,
                        'price' => $this->_model->price,
                        'off_percent' => $percent,
                        'stock' => $this->_model->stock,
                    ]];
                    break;

            }
        }else{
            $price = [['id' => 0,
                'final_price' => $this->_model->price,
                'price' => $this->_model->price,
                'off_percent' => 0,
                'stock' => $this->_model->stock,
            ]];
        }

        return $price;
        $variants = ProductPropertyAssignVariant::find()->andWhere(['product_id' => $this->_model->id])->all();
        if (!empty($variants)) {
            foreach ($variants as $variant) {
                $x = json_decode($variant->property_info, true);
                $propertyName = PropertyName::find()->andWhere(['in', 'id', array_keys($x)])->indexBy('id')->all();
                $propertyValue = PropertySelectiveValue::find()->andWhere(['in', 'id', $x])->indexBy('id')->all();
                $propertyInfo = [];

                foreach ($x as $n => $v) {
                    $propertyInfo[] = [$propertyName[$n]->name => $propertyValue[$v]->value];
                }
                $price[$variant->id] = [
                    'id' => $variant->id,
                    'price' => $variant->price,
                    'final_price' => $variant->price,
                    'stock' => $variant->stock,
                    'property' => $propertyInfo,
                ];

            }
        }

        $this->__getDiscountPrice($price);

        return $price;//new PriceComponent($price);
    }

    public function getComments($perPage = 3, $page = 0)
    {
        $page--;
        /**
         * @var ProductComments[] $comments
         */


        $items = new ActiveDataProvider([
            'query' => $this->_model->getComments()->andWhere(['active' => 1])
                ->limit($perPage)
                ->offset($page * $perPage),
            'pagination' => [
                'page' => $page,
                'pageSize' => !$perPage ? '6' : $perPage],
        ]);

        if ($items->totalCount == 0) {
            return [];
        }
        $result = [];
        foreach ($items->getModels() as $comment) {

            $isBuyer = Cart::find()
                ->innerJoinWith('factor')
                ->andWhere(['product_id' => $this->_model->id])
                ->andWhere(['user_id' => $comment->user_id])
                ->andWhere([Factor::tableName() . '.status' => Factor::STATUS_CANCELLED])
                ->one();

            $user = $comment->user;
            $result[] = [
                'comment' => $comment->comment,
                'name' => empty($user)?"":$user->name,
                'avatar' => empty($user)?"":$user->getAvatarImage(),

                'date' => \Yii::$app->jdate->date("Y/m/d", $comment->created_at),
                'is_buyer' => empty($isBuyer) ? "0" : "1",
            ];
        }
        return $result;
    }

    public function getQuestions($perPage = 3, $page = 0)
    {
        /**
         * @var ProductQuestions[] $questions
         */
        $page--;


        $items = new ActiveDataProvider([
            'query' => $this->_model->getQuestions()->andWhere(['reply_to' => null])
                ->limit($perPage)
                ->offset($page * $perPage),
            'pagination' => [
                'page' => $page,
                'pageSize' => !$perPage ? '6' : $perPage],
        ]);

        if ($items->totalCount == 0) {
            return [];
        }


        $result = [];
        foreach ($items->getModels() as $question) {
            $replies = $question->answers;
            $replyData=[];
            if (!empty($replies)) {

                foreach ($replies as $reply) {

                    $scores = $reply->getProductQuestionsScores()
                        ->select([new \yii\db\Expression('SUM(score) as sum_score'), 'score'])
                        ->groupBy('score')
                        ->indexBy('score')
                        ->asArray()
                        ->all();

                    $isUseful = (int) (isset($scores[1]) ? $scores[1]['sum_score'] : 0);
                    $unUseful = (int) (isset($scores[-1]) ? ($scores[-1]['sum_score'] * (-1)) : 0);

                    $user = $reply->user;
                    $replyData[] =[
                        'body' => "".$reply->body,
                        'name' => $user?$reply->user->name:"",
                        'avatar' => $user?$reply->user->getAvatarImage():'',
                        'isUseful' => $isUseful,
                        'unUseful' => $unUseful,
                    ];
                }

            }

            $user = $question->user;
            $result[] = [
                'body' => "".$question->body,
                'name' => empty($user)?"":$user->name,
                'avatar' => empty($user)?"":$user->getAvatarImage(),
                'date' => \Yii::$app->jdate->date("Y/m/d", $question->created_at),
                'reply' => $replyData,
            ];
        }
        return $result;
    }

    public function toArray()
    {
        $assign = $this->_model->productPropertyAssigns;
        $productProperty = [];

        if (!empty($assign)) {
            foreach ($assign as $porperty) {
                $parent = $porperty->propertyName->parent;
                if (empty($parent)) {
                    $parentTitle = "عمومی";
                } else {
                    $parentTitle = $parent->name;
                }

                $productProperty[$parentTitle][$porperty->propertyName->name][] = $porperty->propertyValue->value;
            }
        }
        $propertyCategory = [];
        foreach ($productProperty as $parentTitle => $propertyName){
            $childs = [];
           foreach ($propertyName as $propertyName => $propertyValues){

               $childs[] = [
                   'title' => $propertyName,
                   'values' => $propertyValues
               ];

           }
           $propertyCategory[] = [
               'title' => $parentTitle,
               'child' => $childs
           ];
        }


        $description = $this->description;
        $descriptionLength = strlen(trim(strip_tags($description)));


        $return = [
            'id' => $this->id,
            'name' => $this->name,
            'second_name' => $this->second_name,
//            'image_id' => $this->getCode(),
//            'shop_id' => $this->getShop_id(),
            'category_id' => $this->category_id,
//            'collection_id' => $this->getCode(),
            'score' => (int) $this->score,
            'created_at' => $this->created_at,
            'visit_count' => (int) $this->visit_count,
            'status' => $this->status,
            'price' => $this->price,
            /**
             * @todo  : baraye sam inja benevis ke nemishe online forokht
             */
            'stock' => $this->stock,
            'description' => ($descriptionLength > 50)?$this->description:"",
            'short_description' => $this->short_description,
            'code' => $this->code,
            'gallery' => $this->getGallery(),
            'image' => $this->getImage(),
            'property' => empty($propertyCategory)?null:$propertyCategory,
            'comments' => $this->getComments(3),
            'questions' => $this->getQuestions(3),
            'isBookmarked' => $this->isBookmarked(),
            'link' => 'https://www.example.com/product/241-'.str_replace(" ","_",$this->name),
            'add_to_basket' => true, // can add this product to basket or have condition
            'is_chargeable' => $this->isChargable(),
            'chargeable_text' => 'با خرید این محصول مبلغ  '.$this->getChargePrice().' تومان به اعتبار کیف شما اضافه می شود و در خرید های بعدی به عنوان تخفیف استفادئه می شود ',
            'chargeable_percent' => $this->getChargePercent(),
        ];

        $limitation = ProductLimitSales::find()->hasProduct(\common\models\product\Product::findOne($this->id))->one();


        if(!empty($limitation)){
            $return['important_description'] = $limitation->message;
            $return['add_to_basket'] = false;
        }
        return $return;
        return (array)$this->_model;
    }

    public function isOnSale(){
        return \common\models\product\Product::find()
            ->where(['product.id' => $this->_model->id])
            ->isOnSale()
            ->exists();
    }

    public function isChargable(){
        if($this->chargeable && !$this->isOnSale()){
            return true;
        }
        return false;
    }

    public function getChargePrice(){
        $chargePrice = 0;
        if($this->isChargable()){
            $chargePrice =  ($this->getChargePercent() * $this->price[0]['final_price'])/100;
        }
        return $chargePrice;
    }

    public function getChargePercent(){
        if($this->isChargable()){
            return $this->chargeable->charge_percent;
        }
        return 0;
    }
    private function isBookmarked(){
        if(!Yii::$app->user->isGuest){
            $fav = ProductBookmark::findOne(['user_id' => Yii::$app->user->getId() , 'product_id' => $this->_model->id]);
            if(!empty($fav)){
                return true;
            }
        }
        return false;
    }

    /**
     * return short detaul
     * @return array
     */
    public function getSummary()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'second_name' => $this->second_name,
            'category_id' => $this->category_id,
            'created_at' => $this->created_at,
            'onsale_expiredate' => 36000,
            'price' => $this->price,
            'stock' => $this->stock,
            'image' => $this->getImage(150),
            'is_chargeable' => $this->isChargable(),
            'chargeable_percent' => $this->getChargePercent(),
        ];
    }

    /**
     * @param Cart $cart
     * @return array
     */
    public function getCartSummary(Cart $cart)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'second_name' => $this->second_name,
            'category_id' => $this->category_id,
            'created_at' => $this->created_at,
            'price' => $cart->price,
            'final_price' => $cart->price - $cart->discounted_price,
            'off_percent' =>  ( ($cart->discounted_price/ $cart->price) * 100),
            'stock' => $this->stock,
            'count' => $cart->count,
            'image' => $this->getImage(),
            'is_chargeable' => $this->isChargable(),
            'chargeable_percent' => $this->getChargePercent(),
        ];
    }


    public function getCategoryRoute()
    {
        $category[] = $this->category;
        if (!empty($category->parent)) {
            $category[] = $category->parent;
        }
        return array_reverse($category);
    }

    public function getModel(){
        return $this->_model;
    }
}
