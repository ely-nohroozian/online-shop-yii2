<?php

namespace common\models\buy;

use common\models\Main;
use Yii;

/**
 * This is the model class for table "coupon".
 *
 * @property int $id
 * @property string|null $title
 * @property string|null $code
 * @property string|null $description
 * @property int|null $discount_type
 * @property int|null $amount
 * @property int|null $free_delivery
 * @property int|null $first_buy
 * @property int|null $started_at
 * @property int|null $created_at
 * @property int|null $expired_at
 * @property int|null $minimum_amount
 * @property int|null $maximum_amount
 * @property int|null $exclude_sale_items
 * @property string|null $products
 * @property string|null $exclude_products
 * @property string|null $categories
 * @property string|null $exclude_categories
 * @property string|null $users
 * @property int|null $usage_limit
 * @property int|null $usage_limit_per_user
 * @property int|null $status
 * @property int|null $exclude_package
 *
 * @property couponMeta[] $couponMetas
 */
class Coupon extends Main
{
    const TYPE_PERCENT = 1;
    const TYPE_FIXED_CART = 2;
    const TYPE_FIXED_PRODUCT = 3;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'coupon';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description'], 'string'],
            [['code'], 'unique' , 'message' => "این کد تخفیف قبلا تولید شده است"],
            ['code', 'match', 'pattern' => '/^[a-zA-Z0-9]+$/'],
            [['discount_type', 'first_buy','amount', 'free_delivery',  'created_at',
                'minimum_amount', 'maximum_amount', 'exclude_sale_items', 'usage_limit', 'usage_limit_per_user', 'status' , 'exclude_package'], 'integer'],
            [['title' , 'discount_type', 'amount',   'started_at', 'expired_at' , 'code'], 'required'],
            [['title', 'code'], 'string', 'max' => 255],
            ['amount', 'integer', 'max' => 100, 'when' => function ($model) {
                return $model->discount_type == self::TYPE_PERCENT;
            }, 'whenClient' => "function (attribute, value) {
                return $('#coupon-discount_type').val() == '1';
            }"],
            [['products', 'exclude_products', 'categories', 'exclude_categories', 'users'] , 'safe']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'title' => ' عنوان',
            'code' => 'کد تخفیف',
            'description' => 'توضیحات',
            'discount_type' => 'نحوه تخفیف',
            'amount' => 'مبلغ کوپن',
            'free_delivery' => 'اجازه حمل و نقل رایگان',
            'started_at' => 'تاریخ شروع کوپن',
            'created_at' => 'تاریخ ایجاد کوپن',
            'expired_at' => 'تاریخ انقضای کوپن',
            'minimum_amount' => 'حداقل هزینه',
            'maximum_amount' => 'حداکثر هزینه',
            'exclude_sale_items' => 'به‌جز محصولات فروش ویژه',
            'products' => 'محصولات',
            'exclude_products' => 'به جز این محصولات',
            'categories' => 'دسته های محصول',
            'exclude_categories' => 'به جز این دسته ها',
            'users' => 'کاربران',
            'usage_limit' => 'محدودیت استفاده در کوپن',
            'usage_limit_per_user' => 'محدودیت مصرف برای هر کاربر',
            'status' => 'وضعیت',
            'first_buy' => 'اولین خرید',
            'exclude_package' => 'به جز پکیج',
        ];
    }


    public function getTypes()
    {
        return [
                self::TYPE_PERCENT => 'تخفیف درصدی محصول',
                self::TYPE_FIXED_CART => 'تخفیف ثابت سبد خرید',
                self::TYPE_FIXED_PRODUCT => 'تخفيف ثابت محصول',

        ];
    }

    public function getTypeName($discount_type = null)
    {
        if ($discount_type === null) {
            $discount_type = $this->discount_type;

            return $this->types[$discount_type];
        }
    }

    public function beforeSave($insert)
    {

        $this->convertDate('started_at');
        $this->convertDate('expired_at');


        $products = $this->products;
        $excludesProducts = $this->exclude_products;
        if(!is_array($excludesProducts)){
            $excludesProducts = [];
        }

        if (!empty($this->products) && is_array($this->products)) {
            $this->products = json_encode(implode(",", array_diff($products, $excludesProducts)));
        }
        if ($excludesProducts) {
            $this->exclude_products = json_encode(implode(",", $excludesProducts));

        }

        $excludesCategoriess = (is_array($this->exclude_categories))?$this->exclude_categories:[];
        if (!empty($this->categories)) {
            $this->categories = json_encode(implode(",", array_diff($this->categories, $excludesCategoriess)));

        }

        if (!empty($excludesCategoriess)) {
            $this->exclude_categories = json_encode(implode(",", $excludesCategoriess));
        }


        if (!empty($this->users) && is_array($this->users)) {
            $this->users = json_encode(implode(",", $this->users));
        }
        return parent::beforeSave($insert); // TODO: Change the autogenerated stub
    }

    private function convertDate($attribute){

        if(is_string($this->$attribute)){
            $this->$attribute = str_replace(["/", "\\", "-"], "-", $this->$attribute);
            if (preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/",$this->$attribute)) {
                $this->$attribute = Yii::$app->dateConverter->fromPersian(explode("-", $this->$attribute))->asTimestamp();
            }
        }
    }

}
