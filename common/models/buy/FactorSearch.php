<?php

namespace common\models\buy;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\buy\Factor;

/**
 * FactorSearch represents the model behind the search form of `common\models\buy\Factor`.
 */
class FactorSearch extends Factor
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'status', 'user_id', 'price', 'discounted_price', 'delivery_price', 'created_at', 'updated_at', 'shop_id', 'payment_type'], 'integer'],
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
        $query = Factor::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> ['defaultOrder' => ['id'=>SORT_DESC]]

        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // remove Empty factory
        $query->innerJoin(Cart::tableName(), Cart::tableName().'.factor_id = '.Factor::tableName().'.id');

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'status' => $this->status,
            'user_id' => $this->user_id,
            'price' => $this->price,
            'discounted_price' => $this->discounted_price,
            'delivery_price' => $this->delivery_price,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'shop_id' => $this->shop_id,
            'payment_type' => $this->payment_type,
        ]);

        return $dataProvider;
    }
}
