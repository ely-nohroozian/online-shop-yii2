<?php

namespace common\models\user;

use common\models\Main;
use common\models\User;
use Yii;

/**
 * This is the model class for table "device_token".
 *
 * @property int $id
 * @property string|null $jwt_token
 * @property string|null $device_id
 * @property int|null $user_id
 * @property int|null $status
 * @property int|null $created_at
 * @property string $device_model
 * @property string $firebase_token
 * @property User $user
 */
class DeviceToken extends Main
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'device_token';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['jwt_token', 'device_id', 'firebase_token'], 'string'],
            [['user_id', 'status', 'created_at'], 'integer'],
            [['device_model', 'firebase_token'], 'required'],
            [['device_model'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'jwt_token' => 'Jwt Token',
            'device_id' => 'Device ID',
            'user_id' => 'User ID',
            'status' => 'Status',
            'created_at' => 'Created At',
            'device_model' => 'Device Model',
            'firebase_token' => 'Firebase Token',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
}
