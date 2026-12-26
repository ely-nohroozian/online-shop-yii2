<?php

namespace common\models\buy;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\buy\Coupon;

/**
 * CouponSearch represents the model behind the search form of `common\models\buy\Coupon`.
 */
class CouponSearch extends Coupon
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'discount_type', 'amount', 'free_delivery', 'started_at', 'created_at', 'expired_at', 'minimum_amount', 'maximum_amount', 'individual_use', 'exclude_sale_items', 'usage_limit', 'usage_limit_per_user', 'status'], 'integer'],
            [['title', 'code', 'description', 'products', 'exclude_products', 'categories', 'exclude_categories', 'users'], 'safe'],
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
        $query = Coupon::find();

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
            'discount_type' => $this->discount_type,
            'amount' => $this->amount,
            'free_delivery' => $this->free_delivery,
            'started_at' => $this->started_at,
            'created_at' => $this->created_at,
            'expired_at' => $this->expired_at,
            'minimum_amount' => $this->minimum_amount,
            'maximum_amount' => $this->maximum_amount,
            'individual_use' => $this->individual_use,
            'exclude_sale_items' => $this->exclude_sale_items,
            'usage_limit' => $this->usage_limit,
            'usage_limit_per_user' => $this->usage_limit_per_user,
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'code', $this->code])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'products', $this->products])
            ->andFilterWhere(['like', 'exclude_products', $this->exclude_products])
            ->andFilterWhere(['like', 'categories', $this->categories])
            ->andFilterWhere(['like', 'exclude_categories', $this->exclude_categories])
            ->andFilterWhere(['like', 'users', $this->users]);

        return $dataProvider;
    }
}
