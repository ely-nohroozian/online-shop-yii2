<?php

namespace common\models\product;

use Yii;

/**
 * This is the model class for table "discount".
 *
 * @property int $id
 * @property int|null $created_at
 * @property int|null $status
 * @property int $type تخفیف درصدی یا ثابت
 * @property int|null $precent برای تخفیف درصدی
 * @property int|null $price برای تخفیف مبلغ ثابت
 * @property string|null $coupon_code کد تخفیف
 * @property int|null $cnt_coupon برای تخفیف تعدادی
 * @property int|null $cnt_coupon_used
 * @property int|null $start_time برای تخفیف زماندار
 * @property int|null $end_time
 * @property int|null $minimum حداقل خرید
 * @property int|null $maximum حداکثر خرید
 * @property int|null $is_first اولین خرید
 * @property string|null $description
 * @property string|null $title عنوان تخفیف
 * @property int|null $product_id محصولات خاص
 * @property int|null $category_id دسته بندی های خاص
 * @property int|null $user_id کاربران خاص
 * @property int|null $shop_id
 */
class Discount extends \yii\db\ActiveRecord
{
    public $categories;
    public $products;
    public $users;

    public $model_id;

    const TYPE_CATEGORY = 1;
    const TYPE_PRODUCT = 2;
    //const TYPE_FIRST_BUY = 3;
    //const TYPE_USER = 4;
    const TYPE_CODE = 5;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'discount';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['created_at', 'status', 'type', 'precent', 'price', 'cnt_coupon', 'cnt_coupon_used', 'start_time', 'end_time', 'minimum', 'maximum', 'is_first', 'product_id', 'category_id', 'user_id', 'shop_id'], 'integer'],
            [['type'], 'required'],
            [['description'], 'string'],
            [['coupon_code'], 'string', 'max' => 8],
            [['title'], 'string', 'max' => 64],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'created_at' => 'Created At',
            'status' => 'Status',
            'type' => 'Type',
            'precent' => 'Precent',
            'price' => 'Price',
            'coupon_code' => 'Coupon Code',
            'cnt_coupon' => 'Cnt Coupon',
            'cnt_coupon_used' => 'Cnt Coupon Used',
            'start_time' => 'Start Time',
            'end_time' => 'End Time',
            'minimum' => 'Minimum',
            'maximum' => 'Maximum',
            'is_first' => 'Is First',
            'description' => 'Description',
            'title' => 'Title',
            'product_id' => 'Product ID',
            'category_id' => 'Category ID',
            'user_id' => 'User ID',
            'shop_id' => 'Shop ID',
        ];
    }
}
