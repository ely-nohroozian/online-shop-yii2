<?php

namespace common\settings\shop;

use common\components\SettingModel;

class Product extends SettingModel
{
    public static function rules()
    {
        return [
            [['active_filter', 'top_property'], 'array'],
            [['watermark_position'], 'string'],
            [['watermark_opacity'], 'integer'],
            //[['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['watermark'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg'],

        ];
    }
    public static function getAttributes(){

        return [
            'watermark' => 'برچسب تصویر'
        ];
    }
}