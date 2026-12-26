<?php


namespace common\models;


use yii\db\ActiveRecord;

class Main extends ActiveRecord
{
    const STATUS_ACTIVATE = 1;
    const STATUS_INACTIVE  = 0;

    public function getStatuses()
    {
        return [
            self::STATUS_ACTIVATE => 'فعال',
            self::STATUS_INACTIVE => 'غیرفعال',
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