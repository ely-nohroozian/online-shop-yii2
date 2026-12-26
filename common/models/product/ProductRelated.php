<?php

namespace common\models\product;

use Yii;

/**
 * This is the model class for table "product_related".
 *
 * @property int $id
 * @property int|null $product_id
 * @property int|null $related_id
 */
class ProductRelated extends \yii\db\ActiveRecord
{
    public $image;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_related';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product_id', 'related_id'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'product_id' => Yii::t('app', 'Product ID'),
            'related_id' => Yii::t('app', 'Related ID'),
        ];
    }
}
