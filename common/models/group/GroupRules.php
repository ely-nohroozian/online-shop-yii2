<?php

namespace common\models\group;

use common\models\Main;
use Yii;

/**
 * This is the model class for table "group_rules".
 *
 * @property int $id
 * @property string|null $path
 * @property int|null $group_id
 * @property int|null $status
 *
 * @property Group $group
 */
class GroupRules extends Main
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'group_rules';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [[ 'group_id', 'status'], 'integer'],
            [['path'], 'string', 'max' => 255],
            [['group_id'], 'exist', 'skipOnError' => true, 'targetClass' => Group::className(), 'targetAttribute' => ['group_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'path' => 'Path',
            'group_id' => 'Group ID',
            'status' => 'Status',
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
}
