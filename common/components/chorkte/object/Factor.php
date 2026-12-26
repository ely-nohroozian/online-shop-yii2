<?php

namespace common\components\chorkte\object;
/**
 * @method void setName(string $value)
 * @method void setMobile(string $value)
 * @method void setFirstName(string $value)
 * @method void setLast(string $value)
 * @method void setNikName(string $value)
 */
class Factor extends ChortkeObject
{
    protected $attributes = [
        "reference" => "فاکتور اصلی",
        'currencyId' => 1,
        'currencyExchange' => 1,
        'factorType' => 'sale',
        'sellerCommission' => 0

    ];

    protected   $mainFields = [
        'accountingCode',
        'title',
        'description',
        'reference',
        'date',
        'dueDate',
        'status',
        'transferPrice',
        'PersonId',
        'personId',
        'factorType',
        'SellerId',
        'WarehouseId',
        'currencyId',
        'currencyExchange',
        'BranchId',
    ];

    protected $products = [];
    public function __construct($title, $id)
    {
        $this->attributes['title'] = $title;
        $this->attributes['accountingCode'] = $id;
        parent::__construct();

    }

    public function addProduct($productId, $quantity, $price, $discount = 0, $unit = "تعداد",  $tax = 0, $description = ""){
        if($tax == 0){
            $tax  = ($price * $quantity) * 0.09;
        }

        $productAPI = Product::Find($productId);
        if(empty($productAPI['id'])){
            \common\models\product\Product::find()->where(['id' => $productId])->one()->updateAPI();
            $productAPI = Product::Find($productId);
        }
        $this->products[] = [
            'productId' => $productAPI['id'],
            'unit' => $unit,
            'quantity' => $quantity,
            'price' => $price,
            'tax' => $tax,
            'description' => $description,
            'discount' => (int) $discount,
        ];
    }


    public function getAttributes(): array
    {
        $this->validator();
        $params =[];
        $params['main']['active'] = true;
        $params['others'] = [];

        foreach ($this->attributes as $index => $value){
            if(in_array($index,$this->mainFields)){
                if($index == 'personId'){
                    $index = 'PersonId';
                }
                $params['main'][$index] = $value;
            }else{
              //  $params['others'][] = [$index=> $value];
            }
        }

        $params['products'] = $this->products;
        return ($params);
    }

}
