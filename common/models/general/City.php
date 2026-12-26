<?php

namespace common\models\general;

use common\models\Main;
use Yii;

/**
 * This is the model class for table "city".
 *
 * @property string|null $id
 * @property string|null $state_id
 * @property string|null $name
 */
class City extends Main
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'city';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'state_id' ], 'integer'],
            [['name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'state_id' => 'استان',
            'name' => 'شهر',
        ];
    }

    /**
     * Gets query for [[Collection]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProvince()
    {
        return $this->hasOne(Province::className(), ['id' => 'state_id']);
    }
}
