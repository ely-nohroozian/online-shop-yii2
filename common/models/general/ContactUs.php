<?php

namespace common\models\general;

use common\models\User;
use Yii;

/**
 * This is the model class for table "contact_us".
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $title
 * @property string|null $body
 * @property string|null $mobile
 * @property int|null $created_at
 * @property string|null $email
 *
 * @property User $user
 */
class ContactUs extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'contact_us';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'created_at'], 'integer'],
            [['email'], 'email'],
            [['body'], 'string'],
//            ['mobile', 'match', 'pattern' => '/^09+[0-9]+[0-9]+[0-9]+[0-9]+[0-9]+[0-9]+[0-9]+[0-9]+[0-9]/'],
            ['mobile', 'trim'],
            [['title', 'mobile', 'email'], 'string', 'max' => 255],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'شناسه کاربر',
            'title' => 'عنوان',
            'body' => 'متن پیام',
            'mobile' => 'شماره همراه',
            'created_at' => 'تاریخ ایجاد',
            'email' => 'ایمیل',
        ];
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
