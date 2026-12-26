<?php

namespace common\models\product;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\product\Discount;

/**
 * DiscountSearch represents the model behind the search form of `common\models\product\Discount`.
 */
class DiscountSearch extends Discount
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'type', 'isPercentage', 'created_at', 'expired_at', 'model_id', 'amount'], 'integer'],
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
        $query = Discount::find();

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
            'type' => $this->type,
            'isPercentage' => $this->isPercentage,
            'created_at' => $this->created_at,
            'expired_at' => $this->expired_at,
            'model_id' => $this->model_id,
            'amount' => $this->amount,
        ]);

        return $dataProvider;
    }
}
