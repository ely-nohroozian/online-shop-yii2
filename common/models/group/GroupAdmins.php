<?php

namespace common\models\group;

use common\models\Main;
use common\models\User;
use Yii;

/**
 * This is the model class for table "group_admins".
 *
 * @property int $id
 * @property int|null $group_id
 * @property int|null $user_id
 *
 * @property Group $group
 * @property User $user
 */
class GroupAdmins extends Main
{
    const TYPE_SUPER_ADMIN = 0;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'group_admins';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'group_id', 'user_id'], 'integer'],
            [['id'], 'unique'],
            [['group_id'], 'exist', 'skipOnError' => true, 'targetClass' => Group::className(), 'targetAttribute' => ['group_id' => 'id']],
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
            'group_id' => 'Group ID',
            'user_id' => 'User ID',
        ];
    }

    /**
     * Gets query for [[Group]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGroup()
    {
        return $this->hasOne(Group::className(), ['id' => 'group_id']);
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
