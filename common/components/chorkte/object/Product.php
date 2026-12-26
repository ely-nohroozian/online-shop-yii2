<?php

namespace common\components\chorkte\object;
/**
 * @method void setName(string $value)
 * @method void setSellPrice(string $value)
 */
// ($product = common\models\product\Product::findOne(73));$product->score+=1;$product->category_id=19;$product->save();$product->errors;
use common\components\chorkte\object\Product as ChortkeProduct;
class Product extends ChortkeObject
{
    protected $attributes = ['personType' => 'customer'];

    protected $mainFields = [
        'accountingCode',
        'title',
        'isProduct',
        'code',
        'barcode',
        'sellPrice',
        'active',
        'salesDescription',
        'buyDescription',
        'buyPrice',
        'saleTax',
        'buyTax',
        'unit',
        'subUnit',
        'conversionRatio',
        'categoryId',
    ];
    public function __construct($title, $id)
    {
        $this->attributes['isProduct'] = 1;
        $this->attributes['title'] = $title;
        $this->attributes['accountingCode'] = $id;
        parent::__construct();
    }




}
