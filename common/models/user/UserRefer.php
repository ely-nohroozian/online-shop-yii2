<?php

namespace common\models\user;

use Yii;
use common\models\User;
/**
 * This is the model class for table "user_refer".
 *
 * @property int $id
 * @property int|null $user_id
 * @property int $refer_id
 * @property int $active
 *
 * @property User $refer
 * @property User $user
 */
class UserRefer extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user_refer';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'refer_id', 'active'], 'integer'],
            [['refer_id'], 'required'],
            [['refer_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['refer_id' => 'id']],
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
            'user_id' => 'User ID',
            'refer_id' => 'Refer ID',
        ];
    }

    /**
     * Gets query for [[Refer]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRefer()
    {
        return $this->hasOne(User::className(), ['id' => 'refer_id']);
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
