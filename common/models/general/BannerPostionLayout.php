<?php

namespace common\models\general;

use Yii;

/**
 * This is the model class for table "banner_position_layout".
 *
 * @property int $id
 * @property int|null $position_id
 * @property string|null $possition_number
 * @property int|null $banner_id
 *
 * @property Banner $banner
 */
class BannerPostionLayout extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'banner_position_layout';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'position_id', 'banner_id'], 'integer'],
            [['possition_number'], 'string', 'max' => 10],
            [['id'], 'unique'],
            [['banner_id'], 'exist', 'skipOnError' => true, 'targetClass' => Banner::className(), 'targetAttribute' => ['banner_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'position_id' => 'Position ID',
            'possition_number' => 'Possition Number',
            'banner_id' => 'Banner ID',
        ];
    }

    /**
     * Gets query for [[Banner]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBanner()
    {
        return $this->hasOne(Banner::className(), ['id' => 'banner_id']);
    }
}
