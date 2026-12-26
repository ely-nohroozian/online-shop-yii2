<?php

namespace common\models\general;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\general\Discount;

/**
 * DiscountSearch represents the model behind the search form of `common\models\general\Discount`.
 */
class DiscountSearch extends Discount
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'created_at', 'status', 'type', 'precent', 'price', 'cnt_coupon', 'cnt_coupon_used', 'start_time', 'end_time', 'minimum', 'maximum', 'is_first', 'product_id', 'category_id', 'user_id', 'shop_id'], 'integer'],
            [['coupon_code', 'description', 'title'], 'safe'],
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
            'created_at' => $this->created_at,
            'status' => $this->status,
            'type' => $this->type,
            'precent' => $this->precent,
            'price' => $this->price,
            'cnt_coupon' => $this->cnt_coupon,
            'cnt_coupon_used' => $this->cnt_coupon_used,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'minimum' => $this->minimum,
            'maximum' => $this->maximum,
            'is_first' => $this->is_first,
            'product_id' => $this->product_id,
            'category_id' => $this->category_id,
            'user_id' => $this->user_id,
            'shop_id' => $this->shop_id,
        ]);

        $query->andFilterWhere(['like', 'coupon_code', $this->coupon_code])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'title', $this->title]);

        return $dataProvider;
    }
}
