<?php

namespace common\settings;

use common\components\SettingModel;

class Shop extends SettingModel
{
    public static function rules()
    {
        return [
            [['status', 'wallet_expiration_period'], 'integer'],
            [['instagram', 'telegram', 'whatsapp', 'twitter', 'linkedin', 'latlng'], 'string'],
            //[['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['logo'], 'collection', 'skipOnEmpty' => true, 'extensions' => 'png, jpg'],

        ];
    }

    public static function getAttributes()
    {
        return [
            'site_name' => \Yii::t('app', 'Site Name'),
            'logo' => \Yii::t('app', 'Site Name'),
            'address' => \Yii::t('app', 'Site Name'),
            'url' => \Yii::t('app', 'Site Name'),
            'email' => \Yii::t('app', 'Site Name'),
            'phone' => \Yii::t('app', 'Site Name'),
            'shipping_cost' => \Yii::t('app', 'Shipping Cost'),
            'minimum_purchase_amount_free_shipping' => \Yii::t('app', 'Minimum purchase amount'),
        ];
    }
}