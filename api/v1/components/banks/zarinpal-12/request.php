<?php
$Amount = $this->payInfo->pl_price;
$CallBackUrl = $this->bankProperties['url_callback'];

$LoginAccount = $this->bankProperties['pass'];
$description = '1';
$email = '';
$mobile = '';
$client = new SoapClient($this->bankProperties['url_webserver'], ['encoding' => 'UTF-8']);
$client->soap_defencoding = 'UTF-8';
$res = $client->PaymentRequest(
    [
        'MerchantID' => $LoginAccount,
        'Amount' => $Amount,
        'Description' => $description,
        'Email' => $email,
        'Mobile' => $mobile,
        'CallbackURL' => $CallBackUrl,
    ]
);
$result = (array)$res;
if($result['Status'] !=100){
   die("error:".$result['Status']);
}
$this->zarinpal_authority = $transaction_id = $result['Authority'];
$this->zarinpal_status = $result['Status'];


