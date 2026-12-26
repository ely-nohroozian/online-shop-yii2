<?php
namespace common\models;

use Yii;
use yii\base\Model;

/**
 * Login form
 */
class LoginForm extends Model
{
    public $todo;
    public $username;
    public $password;
    public $re_password;
    public $rememberMe = true;
    public $referrer;
    public $code;


    private $_user;

    const SCENARIO_FORGETPASSWORD = 'forget';
    const SCENARIO_FORGETPASSWORD_CONFIRMSMS = 'forget-sms';
    const SCENARIO_FORGETPASSWORD_CHANGEPASS = 'forget-chngpass';
    const SCENARIO_REGISTER = 'reg';
    const SCENARIO_LOGIN = 'login';
    const SCENARIO_CHANGEPASSWORD = 'change_pass';


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // public
            [['username', 'password'], 'string'],
            //[['status'], 'integer'],
            ['username', 'match', 'pattern' => '/^09+[0-9]+[0-9]+[0-9]+[0-9]+[0-9]+[0-9]+[0-9]+[0-9]+[0-9]/'],

            // Login
            [['username'], 'required', 'on' => self::SCENARIO_LOGIN],
//            [['username', 'password'], 'required', 'on' => self::SCENARIO_LOGIN],
        //    [['username'], 'isActive', 'on' => self::SCENARIO_LOGIN],
        //    ['password', 'validatePassword', 'on' => self::SCENARIO_LOGIN],
            ['rememberMe', 'boolean'],

            // ChangePassword
            [['oldPass' , 'newPass' , 're_password'], 'required', 'on' => self::SCENARIO_CHANGEPASSWORD],
            ['re_password', 'compare', 'compareAttribute' => 'newPass', 'on' => self::SCENARIO_CHANGEPASSWORD],
            [['newPass', 're_password'], 'string', 'min' => '6', 'on' => self::SCENARIO_CHANGEPASSWORD],

            // Forget Password
            [['code'], 'integer'],
            [['username'], 'required', 'on' => self::SCENARIO_FORGETPASSWORD],
            [['code'], 'required', 'on' => self::SCENARIO_FORGETPASSWORD_CONFIRMSMS],
            ['re_password', 'compare', 'compareAttribute' => 'password', 'on' => self::SCENARIO_FORGETPASSWORD_CHANGEPASS],
            [['password', 're_password'], 'string', 'min' => '6', 'on' => self::SCENARIO_FORGETPASSWORD_CHANGEPASS],
            [['password' , 're_password'], 'required', 'on' => self::SCENARIO_FORGETPASSWORD_CHANGEPASS ],

            // rememberMe must be a boolean value
            // password is validated by validatePassword()
            ['referrer', 'string'],
            ['todo', 'safe'],
        ];
    }


    public function isActive(){

        $user = User::findOne(['username' => $this->username , 'status' => User::STATUS_ACTIVATE]);
        if(empty($user)){
            $this->addError('username', 'کاربر شما وجود ندارد و یا فعال نشده ؛ ');
            return false;
        }
        return true;
    }

    public function attributeLabels()
    {
        return [
            'username' => 'شماره همراه',
            'password' => 'رمز عبور',
            're_password' => 'تکرار رمز عبور',
            'rememberMe' => 'مرا بخاطر داشته باش',

        ];
    }

    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();
            if (!$user || !$user->validatePassword($this->password)) {
                $this->addError($attribute, 'نام کاربری یا رمزعبور اشتباه است');
            }
        }
    }

    /**
     * Logs in a user using the provided username and password.
     *
     * @return bool whether the user is logged in successfully
     */
    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getUser(), $this->rememberMe ? 3600 * 24 * 30 : 0);
        }
        
        return false;
    }

    /**
     * Finds user by [[username]]
     *
     * @return User|null
     */
    protected function getUser()
    {
        if ($this->_user === null) {
            $this->_user = User::findByUsername($this->username);
        }

        return $this->_user;
    }
}
