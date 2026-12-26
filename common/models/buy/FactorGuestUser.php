<?php

namespace common\models\buy;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "factor_guest_user".
 *
 * @property int $id
 * @property int $factor_id
 * @property string|null $guest_id
 * @property int $created_at
 *
 * @property Factor $factor
 */
class FactorGuestUser extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'factor_guest_user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['factor_id'], 'required'],
            [['factor_id', 'created_at'], 'integer'],
            [['guest_id'], 'string', 'max' => 255],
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
            'guest_id' => Yii::t('app', 'Guest ID'),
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
}
