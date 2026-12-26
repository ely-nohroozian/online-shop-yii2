<?php

namespace common\models\buy;

use Yii;

/**
 * This is the model class for table "factor_delivery".
 *
 * @property int $id
 * @property int|null $factor_id
 * @property int|null $address_id
 * @property string|null $delivery_time
 * @property int $delivery_method
 *
 * @property Address $address
 * @property Factor $factor
 */
class FactorDelivery extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'factor_delivery';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['factor_id', 'address_id', 'delivery_method'], 'integer'],
            [['delivery_time'], 'string', 'max' => 255],
            [['address_id'], 'exist', 'skipOnError' => true, 'targetClass' => Address::className(), 'targetAttribute' => ['address_id' => 'id']],
            [['factor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Factor::className(), 'targetAttribute' => ['factor_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'factor_id' => 'Factor ID',
            'address_id' => 'Address ID',
            'delivery_time' => 'Delivery Time',
        ];
    }

    /**
     * Gets query for [[Address]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAddress()
    {
        return $this->hasOne(Address::className(), ['id' => 'address_id']);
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
}
