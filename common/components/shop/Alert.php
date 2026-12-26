<?php


namespace common\components\shop;


use common\components\Sms;
use common\models\Settings;
use common\models\user\product\ProductAlert;
use Yii;
class Alert
{

    private static $_defaultSmsMessage = "";
    private static $_defaultEmailMessage = "";


    public static function check($product_id)
    {


        $alerts = ProductAlert::find()
            ->andWhere(['product_id' => $product_id])
            ->andWhere(['active' => 1])
            ->all();

        foreach ($alerts as $alt) {
            self::sendSMS($alt->user, $alt->product);
            self::sendSMS($alt->user, $alt->product);
        }

    }

    private static function _send($type, $user, $product)
    {
        $variableName = "";
        eval("\$variableName = ProductAlert::SETTING_ALERT_" . strtoupper($type) . "_MESSAGE;");
        $messageSetting = Settings::find()
            ->andWhere(['name' => $variableName])
            ->indexBy('name')
            ->one();

        if (empty($messageSetting)) {
            $message = self::$_defaultSmsMessage;
        } else {
            $message = $messageSetting->value;
        }
        $message = self::parseMessage($message, $user, $product);

        switch ($type) {
            case 'sms':
                Sms::Send($user->username, $message);
                break;
            case 'email':
                Yii::$app->mailer->compose()
                    ->setHtmlBody($message)
                    ->setFrom('from@domain.com')
                    ->setTo($user->email)
                    ->setSubject('Product Alert')
                    ->send();
                break;

        }
    }


    private static function sendSMS($user, $product)
    {
        self::_send("sms", $user, $product);
    }

    private static function sendEmail($user, $product)
    {
        self::_send("email", $user, $product);
    }

    protected static function parseMessage($message, $user, $product)
    {
        $message = str_replace(['%user-name%'], [$user->name], $message);
        return $message;
    }
}