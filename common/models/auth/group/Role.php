<?php

namespace common\models\auth\group;

use Yii;

/**
 * This is the model class for table "authenticate_group_role".
 *
 * @property int $id
 * @property int $auth_id
 * @property string $role
 * @property int $status
 */
class Role extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'authenticate_group_role';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['auth_id', 'status'], 'integer'],
            [['role'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'auth_id' => 'Auth ID',
            'role' => 'Role',
            'status' => 'Status',
        ];
    }
}
