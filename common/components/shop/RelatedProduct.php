<?php


namespace common\components\shop;


use common\models\buy\Cart;
use common\models\buy\Factor;
use common\models\product\Product;
use common\models\product\ProductBestSale;
use common\models\product\ProductRelated;
use yii\db\Query;
use \yii\db\Expression;

class RelatedProduct
{
    protected $_product;
    public function __construct($product_id)
    {
        $this->_product = Product::findOne(['id' => $product_id]);
    }

    public function byCategory($limit = 10){
        return Product::find()->inCategory($this->_product->category_id)->limit($limit)->all();
    }

    public function byPurchased(){
        $query = (new Query())
            ->select(['factor_id'])
            ->from(Cart::tableName())
            ->andWhere(['product_id' => $this->_product->id]);
        $query2 = (new Query())
            ->select('product_id')
            ->from(['ftbl' => $query, 'masterCart' => Cart::tableName()])
            ->andWhere([ '=' ,'masterCart.factor_id' , new Expression('ftbl.factor_id')])
            ->andWhere([ '!=' ,'product_id' , $this->_product->id])
            ->indexBy('product_id')
            ->all();
//            ->createCommand()->getRawSql();var_dump($query2);die;

//        $sql = "
//        select product_id
//        from cart as masterCart ,
//        (select factor_id from cart where product_id = x) as ftbl
//        where masterCart.factor_id = ftbl.factor_id
//        ";
        return array_keys($query2);
    }

    public function byRelatedModel(){
        return Product::find()
            ->innerJoin(ProductRelated::tableName(), ProductRelated::tableName().".related_id = ".Product::tableName().'.id')
            ->andWhere(['product_id' => $this->_product->id])
            ->all();
    }

    public function byBestSale($limit = 10){
        return Product::find()
            ->innerJoin(ProductBestSale::tableName(), Product::tableName().'.id = product_id')
            ->orderBy('order desc')
            ->limit($limit)->all();
    }

    public function getOtherBuys($limit = 10){
        $factors = Cart::find()
            ->innerJoinWith('factor')
            ->andWhere(['product_id' => $this->_product->id])
            ->andWhere([Factor::tableName() . '.status' => Factor::STATUS_CANCELLED])
            ->indexBy('factor_id')
            ->asArray()
            ->all()
        ;
        if(!empty($factors)){
            return  Product::find()
                ->innerJoin(Cart::tableName(), 'product_id = '.Product::tableName().'id')
                ->andWhere([ '!=', 'product_id' , $this->_product->id])
                ->andWhere(['in', 'factor_id', array_keys($factors)])
                ->groupBy(Product::tableName().'id')
                ->orderBy(['COUNT(*)' => SORT_DESC])
                ->limit($limit)->all();
        }

        return $this->byBestSale();
    }
}