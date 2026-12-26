<?php

namespace common\models\score;

use common\models\Main;
use Yii;

/**
 * This is the model class for table "score_items".
 *
 * @property int $id
 * @property string|null $key
 * @property string|null $value
 * @property string|null $expired_at
 * @property int|null $status
 */
class ScoreItems extends Main
{
    const SCORE_BOOKMARK = "bookmark";
    const SCORE_REGISTER = "register";
    const SCORE_SHARE = "share";
    const SCORE_BUY = "buy";
    const SCORE_FIRST_BUY = "first-buy";
    const SCORE_COMMENT = "comment";

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'system_score_items';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status'], 'integer'],
            [['key', 'value', 'expired_at'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'key' => 'عنوان',
            'value' => 'مقدار',
            'status' => 'وضعیت',
            'expired_at' => 'تاریخ انقضا پس از / روز'
        ];
    }

    public function getScores()
    {
        return [
            self::SCORE_BOOKMARK => "bookmark",
            self::SCORE_REGISTER => "register",
            self::SCORE_SHARE => "share",
            self::SCORE_BUY => "buy",
            self::SCORE_FIRST_BUY => "first-buy",
            self::SCORE_COMMENT => "comment",
        ];
    }


}
