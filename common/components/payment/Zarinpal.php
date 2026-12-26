<?php

namespace common\components\payment;

use SoapClient;
use yii\base\Model;

class Zarinpal
{
    public $merchant_id;
    public $callback_url = "http://example.com/verify.php";
    public $testing = true;
    private $_status;
    private $_authority;
    private $_ref_id;

    private $_error;


    public function __construct()
    {
        $config = \Yii::$app->params['zarinpal'];
        $this->merchant_id = $config['merchant_id'];
        $this->testing = $config['testing'];
    }

    public function setError($message)
    {
        $this->_error = $message;
    }

    public function getError(){
        return $this->_error;
    }


    public function setCallBackUrl($url){
        $this->callback_url = $url;
        return $this;
    }

    public function request($amount, $description, $mobile = null, $email = null)
    {

        $metadata = [];
        if (!empty($mobile)) {
            $metadata['mobile'] = $mobile;
        }
        if (!empty($email)) {
            $metadata['email'] = $email;
        }

        $curl = curl_init();

        $postParams = [
            'merchant_id' => $this->merchant_id,
            'amount' => $amount,
            'callback_url' => $this->callback_url,
            'description' => empty($description)?null:$description,
            'metadata' => (empty($metadata) ? [] : json_encode($metadata))
        ];


        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.zarinpal.com/pg/v4/payment/request.json',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($postParams),
            CURLOPT_HTTPHEADER => [
                'accept: application/json',
                'content-type: application/json'
            ],
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $responseParams = json_decode($response);
        if(isset($responseParams->errors)){
            if(empty($responseParams->errors)){
                $this->_authority = $responseParams->data->authority;
                return true;
            }else{
                $this->_authority = false;
                $this->setError($responseParams->errors->message, $responseParams->errors->code);
                return false;
            }
        }else{
            $this->setError('invalid response ', '-999');
            return false;
        }

    }

    public function getAuthority(){
        return $this->_authority;
    }

    public function getRequestUrl($zaringate = false){

        if($this->_authority){
            if ($this->testing) {
                $url = 'https://sandbox.zarinpal.com/pg/StartPay/' . $this->_authority;
            } else {
                $url = 'https://www.zarinpal.com/pg/StartPay/' . $this->_authority;
            }
            return  $url. (($zaringate) ? '/ZarinGate' : '');
        }
        return false;
    }

    public function verify($authority, $amount)
    {


        $postParams = [
            'merchant_id' => $this->merchant_id,
            'amount' => $amount,
            'authority' => $authority,
        ];

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.zarinpal.com/pg/v4/payment/verify.json',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($postParams),
            CURLOPT_HTTPHEADER => [
                'accept: application/json',
                'content-type: application/json'
            ]   ,
        ));



        $result = curl_exec($curl);
        $err = curl_errno($curl);
        curl_close($curl);
        $result = json_decode($result, true);
        if ($err) {
            return null;
        } else {
            if (isset($result['data']['code']) && $result['data']['code'] == 100) {
                $this->_ref_id = $result['data']['ref_id'];
                return true;
            } else {
                $this->setError($result['errors']['message']);
                return false;
//                echo'code: ' . $result['errors']['code'];
            }
        }
        return $this;
    }



    public function getStatus()
    {
        return $this->_status;
    }

    public function getRefId()
    {
        return $this->_ref_id;
    }


}
