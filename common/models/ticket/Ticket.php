<?php

namespace common\models\ticket;

use common\models\Main;
use common\models\User;
use Yii;

/**
 * This is the model class for table "ticket".
 *
 * @property int $id
 * @property int|null $type
 * @property string|null $title
 * @property int|null $status
 * @property int|null $created_at
 * @property int|null $user_id
 *
 * @property User $user
 * @property TicketMessages[] $ticketMessages
 */
class Ticket extends Main
{
    const TYPE_TECHNICAL = 1;
    const TYPE_FINANTIAL = 2;

    const STATUS_OPEN = 1;
    const STATUS_CLOSE = 2;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ticket';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type', 'status', 'created_at', 'user_id'], 'integer'],
            [['title'], 'string', 'max' => 255],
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
            'type' => 'نوع',
            'title' => 'عنوان',
            'status' => 'وضعیت',
            'created_at' => 'تاریخ ایجاد',
            'user_id' => 'شناسه کاربر',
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

    /**
     * Gets query for [[TicketMessages]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTicketMessages()
    {
        return $this->hasMany(TicketMessages::className(), ['ticket_id' => 'id']);
    }

    public function getTypes()
    {
        return [
            self::TYPE_FINANTIAL => "مالی",
            self::TYPE_TECHNICAL => "فنی",
        ];
    }


    public function getTypesName($type = null)
    {
        if ($type === null) {
            $type = $this->type;

            return $this->types[$type];
        }
    }

    public function getStatuses()
    {
        return [
            self::STATUS_CLOSE => "بسته شده",
            self::STATUS_OPEN => "باز",
        ];
    }


    public function getStatusName($status = null)
    {
        if ($status === null) {
            $status = $this->status;

            return $this->statuses[$status];
        }
    }
}
