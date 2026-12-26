<?php

namespace common\components\delivery\postbar;

use GuzzleHttp\Client;

class Postbar
{

    public static function login()
    {
        $tokenFile = \Yii::getAlias('@temp/postbar.token');
        if (file_exists($tokenFile)) {
            return file_get_contents($tokenFile);
        }
        $response = self::POST('login', ['Username' => getenv('POSTBAR_USERNAME'), 'Password' => getenv('POSTBAR_PASSWORD')]);

        if ($response['Token']) {
            if (!empty($response['Token'])) {
                file_put_contents($tokenFile, $response['Token']);
                return $response['Token'];
            }
        }
        return false;
    }


    private $token_id;

    public function __construct($token_id = null)
    {
        if ($token_id == null) {
            $this->token_id = $this->login();
            if ($this->token_id == false) {
                throw new \Exception('مشکل در ورود به سامانه پست بار');
            }

        } else {
            $this->token_id = $token_id;
        }

    }

    public function getState()
    {
        return $this->GET('state/getState', [], $this->token_id);
    }

    public function getTownsByStateId($stateId)
    {
        return $this->GET('town/getTownsByStateId', ['stateId' => $stateId], $this->token_id);
    }

    public function getAllTowns()
    {
        return $this->GET('town/getTowns', [], $this->token_id);
    }

    public function getCartonSizeList(){
        return $this->GET('town/getTowns', [], $this->token_id);

    }

    private static function GET($point, $params = [], $tokenId = null)
    {
        return self::Requesst('GET', $point, $params, $tokenId);
    }

    private static function POST($point, $params = [], $tokenId = null)
    {
        return self::Requesst('POST', $point, $params, $tokenId);
    }

    private static function Requesst($method, $point, $params = [], $tokenId = null)
    {
        $header = [];//['Content-Type: application/x-www-form-urlencoded'];
        if ($tokenId != null) {
            $header['Token'] = $tokenId;
        }


        $client = new Client(['base_uri' => 'https://postex.ir/api/']);
        $response = $client->request(strtoupper($method), $point, ['form_params' => $params, 'headers' => $header]);

        if ($response->getStatusCode() == 200) {
            return json_decode($response->getBody()->getContents(), true);
        }
        return false;

    }

}