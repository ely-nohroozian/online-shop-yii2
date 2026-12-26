<?php

namespace common\models\ticket;

use common\models\Admin;
use common\models\Main;
use common\models\User;
use Yii;

/**
 * This is the model class for table "ticket_messages".
 *
 * @property int $id
 * @property int|null $ticket_id
 * @property string|null $message
 * @property int|null $created_at
 * @property int|null $is_seen
 * @property int|null $admin_id
 *
 * @property Ticket $ticket
 */
class TicketMessages extends Main
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ticket_messages';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ticket_id', 'created_at', 'is_seen' , 'admin_id'], 'integer'],
            [['message'], 'string', 'max' => 255],
            [['ticket_id'], 'exist', 'skipOnError' => true, 'targetClass' => Ticket::className(), 'targetAttribute' => ['ticket_id' => 'id']],
            [['admin_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['ticket_id' => 'admin_id']],

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ticket_id' => 'شناسه تیکت',
            'message' => 'پیام',
            'created_at' => 'تاریخ ایجاد',
            'is_seen' => 'مشاهده شده',
            'admin_id' => 'شناسه ادمین',
        ];
    }

    /**
     * Gets query for [[Ticket]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTicket()
    {
        return $this->hasOne(Ticket::className(), ['id' => 'ticket_id']);
    }

    public function getAdmin()
    {
        return $this->hasOne(User::className(), ['id' => 'admin_id']);
    }


}
