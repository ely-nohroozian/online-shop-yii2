<?php

namespace common\models\user\product;

use Yii;

use common\models\User;
use common\models\product\Product;
/**
 * This is the model class for table "user_product_alert".
 *
 * @property int $id
 * @property int|null $user_id
 * @property int|null $product_id
 * @property int|null $created_at
 * @property int|null $active
 *
 * @property Product $product
 * @property User $user
 */
class ProductAlert extends \yii\db\ActiveRecord
{
    const SETTING_ALERT_SMS_MESSAGE = 'setting_alert_sms_message';
    const SETTING_ALERT_EMAIL_MESSAGE = 'setting_alert_email_message';
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user_product_alert';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'product_id', 'created_at', 'active'], 'integer'],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'user_id' => Yii::t('app', 'User ID'),
            'product_id' => Yii::t('app', 'Product ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'active' => Yii::t('app', 'Active'),
        ];
    }

    /**
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::className(), ['id' => 'product_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
}
