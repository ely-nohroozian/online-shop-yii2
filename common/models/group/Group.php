<?php

namespace common\models\group;

use common\models\Main;
use Yii;

/**
 * This is the model class for table "group".
 *
 * @property int $id
 * @property string|null $title
 * @property int|null $status
 *
 * @property GroupAdmins[] $groupAdmins
 * @property GroupRules[] $groupRules
 */
class Group extends Main
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'group';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status'], 'integer'],
            [['title'], 'unique'],
            [['title' , 'status'], 'required'],
            [['title'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'title' => 'عنوان',
            'status' => 'وضعیت',
        ];
    }

    /**
     * Gets query for [[GroupAdmins]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGroupAdmins()
    {
        return $this->hasMany(GroupAdmins::className(), ['group_id' => 'id']);
    }

    /**
     * Gets query for [[GroupRules]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGroupRules()
    {
        return $this->hasMany(GroupRules::className(), ['group_id' => 'id']);
    }
}
