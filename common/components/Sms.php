<?php

namespace common\components;

use common\components\sms\Rayegansms;
use common\models\general\File;
use common\models\product\Product;
use common\models\Settings;
use common\models\User;
use common\models\user\ActivationCode;
use phpDocumentor\Reflection\Types\Self_;
use Yii;
use yii\base\Component;

class Sms
{
    const TEMP_SMS_ACTIVATE = 1;
    const SETTING_SMS_ACTIVE_MESSAGE = "sms_active_message";

    public $APIURL = "http://restfulsms.com/";

    private static $_defaultActiveCodeMessage = "کد فعال سازی شما : %code%";

    public static function SendCode($mobile, $code = null)
    {

        $messageSetting = Settings::find()
            ->andWhere(['name' => self::SETTING_SMS_ACTIVE_MESSAGE])
            ->one();


        $text =  str_replace('%code%', $code, empty($messageSetting)?self::$_defaultActiveCodeMessage:$messageSetting->value);
        $text = urlencode($text);
        return self::Send($mobile , $text);

    }

    public static function Send($mobile, $message, $options = [])
    {
        $smsProvider = new Rayegansms(getenv('SMS_USERNAME'), getenv('SMS_PASSWORD'));
        return   $smsProvider->SendCustomMessage($mobile, $message);


    }

    public static function Verify($mobile, $code){
        $limitTime = strtotime("-2 minute");
        $activate  = ActivationCode::find()
            ->innerJoinWith('user')
            ->andWhere(['username' => $mobile])
            ->andWhere([ActivationCode::tableName().'.activation_code' => $code])
            ->andWhere(['>', ActivationCode::tableName().'.created_at', $limitTime])
//            ->createCommand()->getRawSql();var_dump($activate);die;
            ->one();

        if(!empty($activate)){
            $activate->delete();
            return true;
        }
        return false;

    }

    public static function sendActivationCode($mobile){
        $limitTime = strtotime("-2 minute");
        $activate  = ActivationCode::find()
            ->innerJoinWith('user')
            ->andWhere(['username' => $mobile])
            ->andWhere(['>', ActivationCode::tableName().'.created_at', $limitTime])
            ->one();

        if(empty($activate)){
            $user = User::find()->andWhere(['username' => $mobile])->one();
            if(!empty($user)){
                $code = rand(1000,9999);
                $activate  = new ActivationCode();
                $activate->created_at = time();
                $activate->user_id = $user->id;
                $activate->activation_code = $code;
                if($activate->save()){
                    $text =  str_replace('%code%', $code, empty($messageSetting)?self::$_defaultActiveCodeMessage:$messageSetting->value);
                    return self::Send($mobile, $text);
                }else{
                    throw new \Exception('خطا در ذخیره سازی کد فعال سازی');
                }
            }else{
                throw new \Exception('شماره همراه در سیستم بافت نشد');
            }
        }else{
            return true;
        }
        return false;
    }

}