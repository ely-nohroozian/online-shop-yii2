<?php


namespace common\components;


use common\models\user\DeviceToken;
use common\models\User;
use Firebase\JWT\JWT;
use Yii;
use yii\web\Cookie;

class JwtComponent
{

    const JWT_VALID_TIME = 94608000;// equal to 1 years in seconds;

    static function generateByUserId($userId)
    {
        $user = User::find()->where(['id' => $userId])->one();
        if (!$user)
            return false;
        $key = getenv('JWT_SECRET');

        $payload = array(
            "iss" => "https://www.example.com",
            "id" => $user->id,
            "name" => $user->name,
            "family" => $user->family,
            "mobile" => $user->mobile,
            "username" => $user->username,
            "exp" => time() + self::JWT_VALID_TIME ,
            'timestamp' => time()
        );

        $jwt = JWT::encode($payload, $key);
        $jwt = 'Bearer ' . $jwt;
        return $jwt;
    }

    static function checkToken($token)
    {
        //remove Bearer sign
        $token = str_replace('Bearer ', '', $token);
        $key = getenv('JWT_SECRET');
        try {
            $data = JWT::decode($token, $key, array('HS256'));
            return $data;
        } catch (\Exception $exception) {
            return false;
        }
    }

    static function isLogin()
    {
        $cookies = Yii::$app->request->cookies;
        $auth = $cookies->get('Authorization');
        if (!$auth)
            $auth = $_COOKIE['Authorization'] ?? '';
        if ($auth)
            $check = JwtComponent::checkToken($auth);
        if (empty($check)) {
            return false;
        }else{
            return true;
        }

    }

    static function getAuthorization()
    {

        $cookies = Yii::$app->response->cookies;
        $authorization = $cookies->get('Authorization') ? $cookies->get('Authorization')->value : null;
        if (!$authorization) {
            $authorization = $_COOKIE['Authorization'] ?? '';
        }
        return $authorization;
    }

    static function addLoginParams($token)
    {

        $cookies = Yii::$app->response->cookies;
        $cookies->add(new Cookie([
            'name' => 'Authorization',
            'value' => $token,
            'path' => '/'
        ]));
        setcookie("Authorization", $token, time() + (365 * 24 * 3600), '/');
        setcookie("Authorization", $token, time() + (365 * 24 * 3600), '/', 'example.com');
        setcookie("Authorization", $token, time() + (365 * 24 * 3600), '/', 'example.com');
        Yii::$app->session->set('Authorization', $token);
    }

    static function removeLoginParams()
    {
        $cookies = Yii::$app->response->cookies;
        $cookies->add(new Cookie([
            'name' => 'Authorization',
            'value' => '',
            'path' => '/',
            'expire' => time() - (365 * 24 * 3600),
            'domain' => 'example.com'
        ]));
        $cookies->add(new Cookie([
            'name' => 'Authorization',
            'value' => '',
            'path' => '/',
            'expire' => time() - (365 * 24 * 3600),
            'domain' => 'example.com'
        ]));
        setcookie("Authorization", '', time() - (365 * 24 * 3600), '/');
        setcookie("Authorization", '', time() - (365 * 24 * 3600), '/', 'example.com');
        setcookie("Authorization", '', time() - (365 * 24 * 3600), '/', 'example.com');
        Yii::$app->session->remove('Authorization');
        if (isset($_COOKIE['Authorization']))
            unset($_COOKIE['Authorization']);
    }

    static function getUserIdByToken($token)
    {
        $parts = explode('.', $token);
        if (!isset($parts[1]))
            return 0;
        $object = json_decode(base64_decode($parts[1]));
        if (!$object)
            return 0;
        return $object->id;
    }

    static function getUserId()
    {
        $token = self::getAuthorization();
        return JwtComponent::getUserIdByToken($token);
    }

    static function checkAuthenticationToken($authorizationToken = null)
    {
        if (!$authorizationToken) {
            return false;
        }
        $authorizationToken = str_replace('Bearer ', '', $authorizationToken);
        $authorizationToken = 'Bearer ' . $authorizationToken;
        $arr = explode(' ', $authorizationToken);
        if (!isset($arr[1]))
            return false;
        $token = $arr[1];
        try {
            $info = JwtComponent::checkToken($token);
            $id = $info ? $info->id : 0;
            self::$userId = $id;
            return $info;
        } catch (\Exception $exception) {
            return false;
        }
    }

    static function getFcmToken()
    {
        $headers = \Yii::$app->request->headers;
        $authorizationToken = $headers['authorization'] ?? null;
        if (!$authorizationToken)
            $authorizationToken = \Yii::$app->request->get('token');

        $device = DeviceToken::findOne(['jwt_token' => str_replace("Bearer ", "", $authorizationToken)]);
        if (!empty($device)) {
            return $device->firebase_token;
        } else {
            return false;
        }
    }

}