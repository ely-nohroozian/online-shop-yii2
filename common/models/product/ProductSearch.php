<?php

namespace common\models\product;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * ProductSearch represents the model behind the search form of `common\models\product\Product`.
 */
class ProductSearch extends Product
{

    const SORT_MOSTVISTED = 1;
    const SORT_NEWEST = 2;
    const SORT_BESTSALE = 3;
    const SORT_CHEAPEST = 4;
    const SORT_EXPENSIVE = 5;
    const SORT_BESTSCORE = 6;

    public $sort;
    public $exist;
    public $onsale;
    public $filter_id;


    public $property_id;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'image_id', 'shop_id', 'collection_id', 'score', 'created_at', 'visit_count', 'status', 'price', 'stock'], 'integer', 'allowArray' => true],
            [['name', 'second_name', 'description', 'code'], 'safe'],
            [['category_id','property_id'], 'safe'],
            [['sort', 'exist', 'filter_id','onsale'], 'safe'],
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
        $this->load($params);
        if (isset($params['sort'])) {
            $this->sort = $params['sort'];
        }

        if(!empty($this->filter_id)){
            $filter = ProductFilters::findOne($this->filter_id);
            if(!empty($filter)){
                foreach ($filter->properties as $_filterPorperty){

                }
            }
        }



        $query = Product::find();

        switch ($this->sort) {
            default:
            case self::SORT_NEWEST:
                $dpSort =  [
                    'defaultOrder' => ['id' => SORT_DESC],
                ];
            break;
            case self::SORT_EXPENSIVE:
                $dpSort =  [
                    'defaultOrder' => ['price' => SORT_DESC],
                ];
            break;
            case self::SORT_CHEAPEST:
                $dpSort =  [
                    'defaultOrder' => ['price' => SORT_ASC],
                ];
            break;
            case self::SORT_BESTSALE:
                $query
                    ->leftJoin(ProductBestSale::tableName(),
                    ProductBestSale::tableName().'.product_id = '.Product::tableName().".id");
                $dpSort =  [
                    'attributes' => [ProductBestSale::tableName().'.order'],
                    'defaultOrder' => [ProductBestSale::tableName().'.order' => SORT_DESC],
                ];
            break;
            case self::SORT_BESTSCORE:
                $query
                    ->leftJoin(ProductBestScore::tableName(),
                    ProductBestScore::tableName().'.product_id = '.Product::tableName().".id");
                $dpSort =  [
                    'attributes' => [ProductBestScore::tableName().'.score'],
                    'defaultOrder' => [ProductBestScore::tableName().'.score' => SORT_DESC],
                ];
            break;
            case self::SORT_MOSTVISTED:
                $dpSort =  [
                    'defaultOrder' => ['visit_count' => SORT_DESC],
                ];
            break;
        }


        // add conditions that should always apply here

//        var_dump($query->createCommand()->getRawSql(), $defaultOrder);die;
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
//            'sort' => ['defaultOrder' => $defaultOrder],
            'sort' => $dpSort,
        ]);



        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }


        if($this->exist){
            $query->isExist();
        }

        if($this->onsale){
            $query->isOnSale();
        }


        // grid filtering conditions

        $query->andFilterWhere([
            Product::tableName().'.id' => $this->id,
            'image_id' => $this->image_id,
            'shop_id' => $this->shop_id,
//            'category_id' => $this->category_id,
            'collection_id' => $this->collection_id,
            'score' => $this->score,
            Product::tableName().'.created_at' => $this->created_at,
            'visit_count' => $this->visit_count,
            Product::tableName().'.status' => $this->status,
            Product::tableName().'.price' => $this->price,
            Product::tableName().'.stock' => $this->stock,
        ]);

        if (!empty($this->category_id)) {
            $this->category_id = (is_array($this->category_id))?array_filter($this->category_id):[$this->category_id];
            $query->joinWith('categories')->andFilterWhere([
                'category_id' => ($this->category_id),
            ]);
//            $query->andFilterWhere([
//                'category_id' => ($this->category_id),
//            ]);
        }

        if($this->name){
            $otherNames = ProductNames::find()
                ->where(['like', 'name', $this->name])
                ->indexBy('product_id')
                ->asArray()
                ->all();
            if(!empty($otherNames) ){
                $keys = array_keys($otherNames);
                //$query->andFilterWhere(['in', 'id', $keys]);
                $query->andFilterWhere(['or',
                    ['in', 'id', $keys],
                    ['like', 'name', $this->name],
                    ['like', 'second_name', $this->name]
                    ]);
            }else{
                $query->andFilterWhere(['or',
                    ['like', 'name', $this->name],
                    ['like', 'second_name', $this->name]
                ]);
            }
        }
        $query
            ->andFilterWhere(['like', 'second_name', $this->second_name])
            //->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'code', $this->code]);


        if($this->property_id){
            $proerptyFilter = [];
//            foreach ($this->property_id as $property_id => $values){
//                $values = array_filter($values);
//                if(!empty($values)){
//                    $proerptyFilter[]
//                }
//            }

            $new = array_filter($this->property_id, function ($var) {
                $data = (array_filter($var));
                if(empty($data)){
                    return false;
                }
                return $data;
            });
            $query->isProperty($new);
        }


        return $dataProvider;
    }



    public static function getSorts()
    {
        return [
            self::SORT_MOSTVISTED  => 'پربازدیدترین ها' ,
            self::SORT_NEWEST  => 'جدیدترین ها' ,
            self::SORT_BESTSALE  => 'پرفروش ترین ها' ,
            self::SORT_CHEAPEST  => 'ارزان ترین ها' ,
            self::SORT_EXPENSIVE  => 'گران ترین ها' ,
            self::SORT_BESTSCORE  => 'پرامتیازترین ها' ,
        ];
    }
}
