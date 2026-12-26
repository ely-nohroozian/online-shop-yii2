<?php


namespace common\components\shop;

use common\components\JwtComponent;
use common\models\score\ScoreItems;
use common\models\User;
use common\models\user\UserScores;
use yii\base\Component;
use yii\db\Expression;

class Credit
{


    public static function calculate()
    {
        $userDetail = User::findOne(['id' => \Yii::$app->user->getId()]);
        if (!empty($userDetail)) {
            $walletAmount = $userDetail->wallet_amount;
        }

        $scores = UserScores::find()
            ->select([
                new Expression('SUM(' . UserScores::tableName() . '.value)'),
            ])
            ->where(['>=', UserScores::tableName() . '.expired_at', time()])
            ->andWhere([ScoreItems::tableName() . '.status' => ScoreItems::STATUS_ACTIVATE])
            ->joinWith('score')
            ->scalar();

        $data = [
            'scores' => empty($scores) ? 0 : $scores,
            'wallet' => $walletAmount,
            'total' => $scores + $walletAmount
        ];

        return $data;


    }

}