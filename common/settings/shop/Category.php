<?php

namespace common\settings\shop;

use common\components\SettingModel;

class Category extends SettingModel
{
    public static function rules()
    {
        return [
//            [['active_filter'], 'array'],
//            [['watermark_position'], 'string'],
            [['main_category', 'special_category'], 'integer'],
            //[['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
//            [['watermark'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg'],

        ];
    }
    public static function getAttributes(){

        return [
            'main_category' => 'دسته بندی اصلی',
            'special_category' => 'دسته بندی اصلی',
        ];
    }
}