<?php

namespace common\components;

use common\models\log\ErrorLog;
use common\models\score\ScoreItems;
use common\models\user\UserScores;
use phpDocumentor\Reflection\Types\Self_;
use Yii;
use \yii\db\ActiveRecord;
use yii\helpers\Html;

class Score
{
    const SCORE_BOOKMARK = "bookmark";
    const SCORE_REGISTER = "register";
    const SCORE_SHARE = "share";
    const SCORE_BUY = "buy";
    const SCORE_FIRST_BUY = "first-buy";
    const SCORE_COMMENT = "comment";
    const SCORE_QUESTION = "question";

    public static function submit($type)
    {
        if (in_array($type, self::getScores())) {
            $scoreDetail = ScoreItems::findOne(['key' => $type , 'status' => ScoreItems::STATUS_ACTIVATE]);
            if(!empty($scoreDetail)){
                $model = new UserScores();
                if(!empty($scoreDetail->expired_at)){
                    $expireTime = $scoreDetail->expired_at ;
                    $model->expired_at =  strtotime('+' .$expireTime. ' days');
                }
                $model->user_id = Yii::$app->user->getIdentity()->getId();
                $model->score_id = $scoreDetail->id;
                $model->value = $scoreDetail->value;
                if($model->save()){
                    return true;
                }
            }

        }
    }

    public static function getScores()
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
