<?php

namespace common\models\product;

use Yii;

/**
 * This is the model class for table "discount_id".
 *
 * @property int $id
 * @property int|null $discount_id
 * @property int|null $model_id
 */
class DiscountId extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'discount_id';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['discount_id', 'model_id'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'discount_id' => 'Discount ID',
            'model_id' => 'Model ID',
        ];
    }
}
