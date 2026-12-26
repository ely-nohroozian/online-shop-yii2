<?php

namespace common\models\buy;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "delivery".
 *
 * @property int $id
 * @property int|null $factor_id
 * @property int|null $status
 * @property int|null $created_at
 *
 * @property Factor $factor
 */
class Delivery extends \yii\db\ActiveRecord
{

    const STATUS_PENDING  = 0;
    const STATUS_SENDING  = 8;
    const STATUS_DELIVERED  = 10;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'delivery';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['factor_id', 'status', 'created_at'], 'integer'],
            [['factor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Factor::className(), 'targetAttribute' => ['factor_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'factor_id' => Yii::t('app', 'Factor ID'),
            'status' => Yii::t('app', 'Status'),
            'created_at' => Yii::t('app', 'Created At'),
        ];
    }

    /**
     * Gets query for [[Factor]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFactor()
    {
        return $this->hasOne(Factor::className(), ['id' => 'factor_id']);
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => null,
                'value' => time(),
            ],
        ];
    }

    /**
     * {@inheritdoc}
     * @return DeliveryQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new DeliveryQuery(get_called_class());
    }

    public function getStatusList(){
        return  [
            self::STATUS_PENDING => 'در حال بررسی',
            self::STATUS_SENDING => 'در حال ارسال',
            self::STATUS_DELIVERED => 'دریافت شد',

        ];
    }

    public function getStatusTitle(){

        return $this->getStatusList()[$this->status];
    }


}
