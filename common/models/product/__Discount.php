<?php

namespace common\models\product;

use common\models\Main;
use common\models\shop\Shop;
use Yii;

/**
 * This is the model class for table "discount".
 *
 * @property int $id
 * @property int $shop_id
 * @property int|null $type
 * @property int|null $isPercentage
 * @property int|null $created_at
 * @property int|null $expired_at
 * @property int|null $amount
 * @property int|null $status
 * @property int|null $first_buy
 * @property string|null $code
 * @property Shop $shop
 */
class Discount extends Main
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
            [['type', 'isPercentage', 'created_at', 'amount', 'status', 'first_buy'], 'integer'],
            [['code'], 'string'],
            [['type', 'isPercentage', 'created_at', 'expired_at', 'amount' , 'shop_id'], 'required'],
            ['code', 'unique'],
            [['categories'], 'required', 'when' => function ($model) {
                return $model->type == "1";
            }, 'whenClient' => "function (attribute, value) {
                return $('#discount-type').val() == '1';
            }"],
            [['products'], 'required', 'when' => function ($model) {
                return $model->type == "2";
            }, 'whenClient' => "function (attribute, value) {
                return $('#discount-type').val() == '2';
            }"],
            [['code'], 'required', 'when' => function ($model) {
                return $model->type == "5";
            }, 'whenClient' => "function (attribute, value) {
                return $('#discount-type').val() == '5';
            }"],
            ['amount', 'integer', 'max' => 100, 'when' => function ($model) {
                return $model->isPercentage == 1;
            }, 'whenClient' => "function (attribute, value) {
                return $('#discount-ispercentage').is(':checked') ;
            }"],
            [['categories', 'products', 'users' , 'model_id'], 'safe'],
            [['shop_id'], 'exist', 'skipOnError' => true, 'targetClass' => Shop::className(), 'targetAttribute' => ['shop_id' => 'id']],


        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'شناسه تخفیف',
            'type' => 'نوع تخفیف',
            'isPercentage' => 'تخفیف به درصد',
            'created_at' => 'تاریخ ایجاد',
            'expired_at' => 'تاریخ انقضا',
            'amount' => 'مقدار تخفیف',
            'status' => 'وضعیت',
            'categories' => 'لیست دسته بندی ها',
            'products' => 'لیست محصولات',
            'users' => 'لیست کاربران',
            'code' => 'کد تخفیف',
            'first_buy' => 'اولین خرید',
            'shop_id' => 'فروشگاه',
            'model_id' => 'شناسه محصول/دسته بندی'
        ];
    }

    public function getDiscounts()
    {
        return [
            self::TYPE_CATEGORY => "دسته بندی خاص",
            self::TYPE_PRODUCT => "محصول خاص",
            //self::TYPE_FIRST_BUY => "اولین خرید",
            //self::TYPE_USER => "کاربر خاص",
            self::TYPE_CODE => "کد تخفیف",
        ];
    }

    public function getDiscountsName($type = null)
    {
        if ($type === null) {
            $type = $this->type;

            return $this->discounts[$type];
        }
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
}
