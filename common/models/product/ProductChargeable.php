<?php

namespace common\models\product;

use common\models\Main;
use Yii;

/**
 * This is the model class for table "product_chargeable".
 *
 * @property int $id
 * @property int|null $product_id
 * @property int|null $charge_percent
 *
 * @property Product $product
 */
class
ProductChargeable extends Main
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_chargeable';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product_id'], 'integer'],
            [['charge_percent'], 'number'  , 'max' => 100, 'min' =>0],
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
            'charge_percent' => 'مقدار شارژ',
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
