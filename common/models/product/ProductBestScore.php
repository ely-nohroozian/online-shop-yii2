<?php

namespace common\models\product;

use common\models\Main;
use Yii;

/**
 * This is the model class for table "product_best_score".
 *
 * @property int $id
 * @property int|null $product_id
 * @property int|null $score
 *
 * @property Product $product
 */
class
ProductBestScore extends Main
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_best_score';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product_id'], 'integer'],
                [['score'], 'number'  , 'max' => 5, 'min' =>0],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'product_id' => 'شناسه محصول',
            'score' => 'امتیاز',
        ];
    }

    /**
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::className(), ['id' => 'product_id']);
    }
}
