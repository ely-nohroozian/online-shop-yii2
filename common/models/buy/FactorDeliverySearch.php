<?php

namespace common\models\buy;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\buy\FactorDelivery;

/**
 * FactorDeliverySearch represents the model behind the search form of `common\models\buy\FactorDelivery`.
 */
class FactorDeliverySearch extends FactorDelivery
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'factor_id', 'address_id'], 'integer'],
            [['delivery_time'], 'safe'],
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
        $query = FactorDelivery::find();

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

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'factor_id' => $this->factor_id,
            'address_id' => $this->address_id,
        ]);

        $query->andFilterWhere(['like', 'delivery_time', $this->delivery_time]);

        return $dataProvider;
    }
}
