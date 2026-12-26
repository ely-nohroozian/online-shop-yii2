<?php

namespace common\models\template;

use common\models\shop\ShopTemplate;
use Yii;

/**
 * This is the model class for table "template".
 *
 * @property int $id
 * @property string|null $title
 * @property int|null $status
 *
 * @property ShopTemplate[] $shopTemplates
 */
class Template extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'template';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status'], 'integer'],
            [['title' , 'fa_title'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'title' => 'عنوان انگلیسی قالب',
            'status' => 'وضعیت',
            'fa_title' => 'عنوان فارسی'
        ];
    }

    /**
     * Gets query for [[ShopTemplates]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getShopTemplates()
    {
        return $this->hasMany(ShopTemplate::className(), ['template_id' => 'id']);
    }
}
