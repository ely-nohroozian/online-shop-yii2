<?php

namespace common\models\user;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\user\UserScores;

/**
 * UserScoresSearch represents the model behind the search form of `common\models\user\UserScores`.
 */
class UserScoresSearch extends UserScores
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'score_id', 'user_id', 'value', 'expired_at'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = UserScores::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> ['defaultOrder' => ['id'=>SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'score_id' => $this->score_id,
            'user_id' => $this->user_id,
            'value' => $this->value,
            'expired_at' => $this->expired_at,
        ]);

        return $dataProvider;
    }
}
