<?php


namespace common\components;

/**
 * @todo : set method for best performance
 */

use common\models\User;
use Firebase\JWT\JWT;
use yii\web\Cookie;
use yii\web\IdentityInterface;
use Yii;

class JwtUserComponent extends \yii\web\User
{

    const METHOD_JWT = 'jwt';
    const METHOD_SESSION = 'session';
    const METHOD_COOKIE = 'cookie';

    private $_headerName = 'Authorization';
    private $_defaultDuration = 94608000;// equal to 1 years in seconds;
    public $secretKey = '';

    public $method = [self::METHOD_JWT, self::METHOD_COOKIE, self::METHOD_SESSION];

    private $_token;


    public function getGuestId()
    {

        if (in_array(self::METHOD_SESSION, $this->method)) {
            if (Yii::$app->session->has('guest_identity')) {
                return Yii::$app->session->get('guest_identity');
            } else {
                $id = uniqid("guest_");
                Yii::$app->session->set('guest_identity', $id);
                return $id;
            }
        }

        if (in_array(self::METHOD_JWT, $this->method)) {
            $headers = $this->getAuthorizationHeader();
            if (preg_match('/Bearer\s(\S+)/', $headers, $matches)) {
                $this->_token = $matches[1];
            } else {
                if(isset($_COOKIE[$this->_headerName])){
                    $this->_token = $_COOKIE[$this->_headerName];
                }
            }
            try {
                $data = JWT::decode($this->_token, $this->secretKey, ['HS256']);
                if(isset($data->guest_id)){
                    return $data->guest_id;
                }else{
                    return false;
                }
            } catch (\Exception $e) {
                return false;
            }
        }

    }



    public function getToken()
    {
        return $this->_token;
    }

    public function login(IdentityInterface $identity, $duration = 0)
    {

        // When call this function means user has been logined....
        $this->_token = $this->generateToken($identity, $duration);

        $this->addCookie($this->_token, $duration);
        return parent::login($identity, $duration);
    }

    public function generateGuestToken(){
        $payload = [
            "guest_id" => uniqid('guest_'),
            "exp" => strtotime("+1 year"),
            'timestamp' => time()
        ];
        $jwt = JWT::encode($payload, $this->secretKey);
        return $jwt;

    }
    private function generateToken(IdentityInterface $identity, $duration = 0)
    {
//        $user = User::find()->where(['id' => $userId])->one();
//        if (!$user)
//            return false;


        $payload = [
            "id" => $identity->getId(),
//            "name" => $user->name,
//            "family" => $user->family,
//            "mobile" => $user->mobile,
//            "username" => $user->username,
//            "exp" => time() + ($duration == 0)?$this->_defaultDuration:$duration,
            "exp" => time() + $this->_defaultDuration,
            'timestamp' => time()
        ];
        $jwt = JWT::encode($payload, $this->secretKey);
        return $jwt;
    }


    private function addCookie($token, $duration = 0)
    {

//        $cookies = Yii::$app->response->cookies;
//
//        var_dump(1);
//        $cookies->add(new \yii\web\Cookie([
//            'name' => 'Authorization2',
//            'value' => $token,
////            'expire' => time() + (($duration == 0)?$this->_defaultDuration:$duration),
//        ]));

        setcookie($this->_headerName, $token, time() + $this->_defaultDuration);
        //setcookie("Authorization", $token, time() + (($duration == 0)?$this->_defaultDuration:$duration));
    }


    /**
     * Returns a value indicating whether the user is a guest (not authenticated).
     * @return bool whether the current user is a guest.
     * @see getIdentity()
     */
    public function getIsGuest()
    {
        return (empty($this->getIdentity()));
    }

    public function getIdentity($autoRenew = true)
    {
        $headers = $this->getAuthorizationHeader();



        if (in_array(self::METHOD_JWT, $this->method) && (!empty($headers) || isset($_COOKIE[$this->_headerName]))) {



            if (preg_match('/Bearer\s(\S+)/', $headers, $matches)) {
                $this->_token = $matches[1];
            } else {
                if(isset($_COOKIE[$this->_headerName])){
                    $this->_token = $_COOKIE[$this->_headerName];
                }
            }

            try {
                $data = JWT::decode($this->_token, $this->secretKey, ['HS256']);
                $class = $this->identityClass;
                if(isset($data->id)){
                    return $class::findIdentity($data->id);
                }else{
                    return false;
                }
            } catch (\Exception $e) {
                return false;
            }


        } elseif (in_array(self::METHOD_SESSION, $this->method)) {
            return parent::getIdentity();
        } else {
            if(empty($this->method)){
                throw new \Exception('Login method not set in config user component');
            }
            return false;
        }
        return null;
    }

    public function logout($destroySession = true)
    {
        setcookie($this->_headerName, null, -1);
        unset($_COOKIE[$this->_headerName]);
        return parent::logout($destroySession); // TODO: Change the autogenerated stub
    }


    private function getAuthorizationHeader()
    {
        $headers = null;
        if (isset($_SERVER['Authorization'])) {
            $headers = trim($_SERVER["Authorization"]);
        } else if (isset($_SERVER['HTTP_AUTHORIZATION'])) { //Nginx or fast CGI
            $headers = trim($_SERVER["HTTP_AUTHORIZATION"]);
        } else if (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) { // redirect apache
            $headers = trim($_SERVER["REDIRECT_HTTP_AUTHORIZATION"]);
        } elseif (function_exists('apache_request_headers')) {
            $requestHeaders = apache_request_headers();
            // Server-side fix for bug in old Android versions (a nice side-effect of this fix means we don't care about capitalization for Authorization)
            $requestHeaders = array_combine(array_map('ucwords', array_keys($requestHeaders)), array_values($requestHeaders));
            //print_r($requestHeaders);
            if (isset($requestHeaders['Authorization'])) {
                $headers = trim($requestHeaders['Authorization']);
            }
        }
        return $headers;
    }


    public function getId()
    {
        return parent::getId(); // TODO: Change the autogenerated stub
    }
}