<?php

namespace common\models\instagram\import;

use common\models\Main;
use common\models\shop\Shop;
use common\models\User;
use Yii;

/**
 * This is the model class for table "instagram_import_schedule".
 *
 * @property int $id
 * @property int|null $shop_id
 * @property int|null $media_id
 * @property int|null $status
 *
 * @property Shop $shop
 */
class Schedule extends Main
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'instagram_import_schedule';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['shop_id', 'media_id', 'status'], 'integer'],
            [['shop_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['shop_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'shop_id' => 'Shop ID',
            'media_id' => 'Media ID',
            'status' => 'status',
        ];
    }

    /**
     * Gets query for [[Shop]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getShop()
    {
        return $this->hasOne(Shop::className(), ['id' => 'shop_id']);
    }
}
