<?php

namespace common\components\payment;

use SoapClient;
use yii\base\Model;

class Zibal
{
    public $merchant_id = "xxxx";
    public $callback_url = "http://example.com/verify.php";
    public $testing = true;
    private $_status;
    private $_authority;
    private $_ref_id;

    private $_error;


    public function __construct()
    {
        $config = \Yii::$app->params['zibal'];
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

    protected function _post($path, $parameters)
    {
        $url = 'https://gateway.zibal.ir/v1/'.$path;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS,json_encode($parameters));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response  = curl_exec($ch);
        curl_close($ch);
        return json_decode($response);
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


        $parameters = array(
            "merchant"=> $this->merchant_id,
            "callbackUrl"=> $this->callback_url,//required
            "amount"=> $amount,//required

            "orderId"=> time(),//optional
            "mobile"=> $mobile??"",//optional
            "description"=> $description,//optional
//            "multiplexingInfos"=> array(//optional
//                array("id"=> "self","amount"=> 150000),
//                array("bankAccount"=> "IR000000000000000000000000","amount"=> 50000),
//            )
        );


//        $postParams = [
//            'merchant_id' => $this->merchant_id,
//            'amount' => $amount,
//            'callback_url' => $this->callback_url,
//            'description' => empty($description)?null:$description,
//            'metadata' => (empty($metadata) ? [] : json_encode($metadata))
//        ];



        $response = $this->_post('request', $parameters);

        if ($response && $response->result == 100)
        {
            $this->_authority = $response->trackId;
            return true;
        }
        return false;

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

    public function getRequestUrl(){

        if($this->_authority){
            return  "https://gateway.zibal.ir/start/". $this->_authority;
        }
        return false;
    }

    public function verify($trackId, $amount)
    {
        $parameters = [
            'merchant' => $this->merchant_id,
            'trackId' => $trackId,
        ];
        $response = $this->_post('verify', $parameters);
        if ($response->result == 100) {
            $this->_ref_id = $response->refNumber;
            return true;
        } else {
            $this->setError($response->message);
            return false;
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
