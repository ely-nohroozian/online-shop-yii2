<?php


namespace common\components\shop;


use common\models\product\Product;

class ProductComparison
{
    protected $_products = [];

    public function addProduct(Product $product){
        $this->_products[$product->id] = $product;
    }

    public function getProduct($product_id){
        return $this->_products[$product_id];
    }

    public function getProductsIdList(){
        return array_keys($this->_products);
    }

    public function comparison(){
        $productProperty = [];
        foreach ($this->_products as $product){
            $assign = $product->productPropertyAssigns;
            foreach ($assign as $porperty) {
                $productProperty[$porperty->propertyName->name][$product->id][] = $porperty->propertyValue->value;
            }
//            $productProperty['price'][$product->id][] = $product->price;
        }
        return $productProperty;
    }
}