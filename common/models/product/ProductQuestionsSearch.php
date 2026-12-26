<?php

namespace common\models\product;

use common\models\product\ProductQuestions;
use common\models\User;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * ProductQuestionsSearch represents the model behind the search form of `common\models\product\ProductQuestions`.
 */
class ProductQuestionsSearch extends ProductQuestions
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'product_id', 'user_id', 'created_at', 'active', 'reply_to'], 'integer'],
            [['body'], 'safe'],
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
        $query = ProductQuestions::find();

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
            'product_id' => $this->product_id,
            'user_id' => $this->user_id,
            'reply_to' => $this->reply_to,
            'created_at' => $this->created_at,
            'active' => $this->active,
        ]);

        if($this->reply_to == 0){
            $query->andFilterWhere(['is', 'reply_to', new \yii\db\Expression('null')]);
        }

        $query->andFilterWhere(['like', 'body', $this->body]);

        return $dataProvider;
    }
}
