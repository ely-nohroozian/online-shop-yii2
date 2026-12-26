<?php

namespace common\components\chorkte\api;

use common\components\chorkte\object\ChortkeObject;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use GuzzleHttp\Psr7\Request;

class ApiAbstract
{
    private $baseUrl = "https://api.chortke.app/v2/";
    protected $endPoint = '';


    protected function getEndPointName(){
        return str_replace("/", "", $this->endPoint);
    }
    public function updateOrCreate($id, $params){
        if($id == null){
            return $this->post($params);
          // $this->endPoint = substr($this->endPoint, 0, -2)."/";
        }else{
            return $this->put($params, $id);
        }
    }
    public function post($params = [], $id = null){
        return $this->request($id, $params, 'post');
    }

    public function put($params = [], $id = null){
        return $this->request($id, $params, 'put');
    }
    public function get($id){
        return $this->request($id, [], 'get');
    }
    public function delete($id){
        return $this->request($id, [], 'delete');
    }

    protected function getAccountingId(int $id){
        return substr("0000".$id, -4);
    }
    public function find($id){
        $id = $this->getAccountingId($id);
        $client = new Client();
        $businessToken = \Yii::$app->params['chortke']['token'];
        $headers = [
            'Authorization' => 'Bearer '.$businessToken
        ];
        $options = [
            'multipart' => [
                [
                    'name' => 'column',
                    'contents' => 'accountingCode'
                ],
                [
                    'name' => 'columnType',
                    'contents' => 'string'
                ],
                [
                    'name' => 'filterType',
                    'contents' => '5'
                ],
                [
                    'name' => 'primarySearch',
                    'contents' => $id
                ],
            ]];
        if($this->getEndPointName() == 'factors'){
            $request = new Request('POST', 'https://api.chortke.app/v2/'.$this->getEndPointName()."/list?factorType=allFactors", $headers);
        }else{
            $request = new Request('POST', 'https://api.chortke.app/v2/'.$this->getEndPointName()."/list", $headers);
        }
        try{
            $res = $client->send($request, $options);
        }catch (ServerException $exception){
            var_dump($exception->getMessage(), $options);
            die;
        }
        $prods = json_decode($res->getBody()->getContents(), true);
        $results = $prods[$this->getEndPointName()];
        if(count($results)){
            return current($results);
        }
        return null;
    }


    protected function request($id = null, $params = [], $method = 'post'){
        if($params instanceof ChortkeObject){

            if(in_array(strtolower($method), ['post', 'put']) && strpos($this->endPoint, 'factors') !== false ){
                $formData = json_encode($params->getAttributes());
            }else{
                $data = $params->getAttributes();
//            if(isset['main']['accountingCode']){}
                $objectParams['formData'] = json_encode($data);
                $formData = json_encode($objectParams);
//            $formData["formData"]
            }
        }else{
            $formData["formData"] = $params;
        }

        $businessToken = \Yii::$app->params['chortke']['token'];

        $client = new Client();
        $headers = [
            'debug' => true,
            'Authorization' => 'Bearer '.$businessToken,
            'Content-Type' => 'application/json'
        ];


        try{
//            var_dump($method , $formData);
            $request = new Request(strtoupper($method), 'https://api.chortke.app/v2/'.$this->endPoint.$id, $headers, $formData);
            $response = $client->send($request);
            $status = $response->getStatusCode();
            if ($status === 200 || $status === 201 ) {
                $res = json_decode($response->getBody(), true);
                if (isset($res['success']) && $res['success']) {
                    return true;
                    // {
                    //    success: true,
                    //    message: 'server message',
                    //    data: {...}
                    // }
                }elseif(isset($res[$this->getEndPointName()]) || $res[substr($this->getEndPointName(), 0, -1)]){
                    return true;
                }
            } else {
                $error = $response->getBody()->getContents();
                var_dump("Error", $error);die;
            }
        }catch (ClientException $exception){
            var_dump("Exception : ", $exception->getMessage());die;
        }

    }

}