<?php

namespace common\models\user;

use common\models\score\ScoreItems;
use common\models\User;
use Yii;

/**
 * This is the model class for table "user_scores".
 *
 * @property int $id
 * @property int|null $score_id
 * @property int|null $user_id
 * @property int|null $value
 * @property int|null $expired_at
 *
 * @property ScoreItems $score
 * @property User $user
 */
class UserScores extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user_scores';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['score_id', 'user_id', 'value', 'expired_at'], 'integer'],
            [['score_id'], 'exist', 'skipOnError' => true, 'targetClass' => ScoreItems::className(), 'targetAttribute' => ['score_id' => 'id']],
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
            'score_id' => 'Score ID',
            'user_id' => 'User ID',
            'value' => 'Value',
            'expired_at' => 'Expired At',
        ];
    }

    /**
     * Gets query for [[Score]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getScore()
    {
        return $this->hasOne(ScoreItems::className(), ['id' => 'score_id']);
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
