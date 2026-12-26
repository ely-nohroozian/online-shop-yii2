<?php

namespace common\models\log;

use common\models\User;
use Yii;

/**
 * This is the model class for table "cp_error_log".
 *
 * @property int $id
 * @property string|null $path
 * @property string|null $txt
 * @property int|null $created_at
 * @property int|null $type
 * @property int|null $ip
 * @property int|null $device_id
 * @property int|null $platform
 * @property int|null $user_id
 */
class ErrorLog extends \yii\db\ActiveRecord
{
    const TYPE_ERROR_MODEL = 101 ;

    const PLATFORM_API = 1;
    const PLATFORM_WEB  = 0;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'error_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['created_at' , 'type' , 'platform'], 'integer'],
            [['txt'], 'string'],
            [['path'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'path' => 'path',
            'txt' => 'txt',
            'created_at' => 'created at',
            'type' => 'type',
            'platform' => 'platform'
        ];
    }

    public function getUser(){
        return $this->hasOne(User::className() , ['id' => 'user_id']);
    }
}
