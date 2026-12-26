<?php

namespace common\models\buy;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\buy\OnSale;

/**
 * OnSaleSearch represents the model behind the search form of `common\models\buy\OnSale`.
 */
class OnSaleSearch extends OnSale
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'discount_type', 'discount_amount', 'started_at', 'created_at', 'expired_at', 'status'], 'integer'],
            [['title'], 'safe'],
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
        $query = OnSale::find();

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
            'discount_type' => $this->discount_type,
            'discount_amount' => $this->discount_amount,
            'started_at' => $this->started_at,
            'created_at' => $this->created_at,
            'expired_at' => $this->expired_at,
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title]);

        return $dataProvider;
    }
}
