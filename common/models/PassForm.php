<?php

namespace common\models;

use common\components\Sms;
use Mpdf\Tag\U;
use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Signup form
 */
class PassForm extends Model
{

    public $oldPass;
    public $newPass;
    public $re_password;
    public $referrer;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [

            [['oldPass', 'newPass', 're_password'], 'required'],
            ['re_password', 'compare', 'compareAttribute' => 'newPass'],
            [['newPass', 're_password'], 'string', 'min' => '6'],
            [['referrer'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'oldPass' => 'رمز عبور قدیم',
            'newPass' => 'رمز عبور جدید',
            're_password' => 'تکرار رمز عبور جدید',
        ];
    }


    public function changePass()
    {
        if (!$this->validate()) {
            return null;
        }
        $user = User::findOne(['id' => Yii::$app->user->getId()]);
        if ($user) {
            if ($user->password_hash != Yii::$app->security->generatePasswordHash($this->oldPass)) {
                return $this->addError('oldPass', 'رمزعبور قدیمی اشتباه است');
            }
            $user->password_hash = Yii::$app->security->generatePasswordHash($this->newPass);
            if ($user->save()) {
                return $user;
            }
        }
    }

}
