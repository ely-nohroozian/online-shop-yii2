<?php


$get = Yii::$app->request->get();
$client = new SoapClient($this->bankProperties['url_webserver'], ['encoding' => 'UTF-8']);
$res= $client->PaymentVerification(
    [
        'MerchantID' => $this->bankProperties['pass'],
        'Authority'  => $this->payInfo->pl_transaction_id,
        'Amount'     => $this->payInfo->pl_price,
    ]
);
$result = (array)$res;

$resulPayment = [];
if($result['Status'] == '100'){
    $this->paymentLog($this->payInfo->pl_id, $result, $this->payInfo->pl_status);
    $this->ChangePayStatus($this->payInfo, \app\models\PayLog::STATUS_BANK_BACK_SUCCESS);
    $school =$this->createSchool($this->payInfo);
    $msg = "";
    $msg .= "پرداخت با موفقیت انجام شد" . '<br>';
    $msg .= '  شماره ارجاع بانک :' . $result['RefID'];
    $resulPayment = ['type' => 'success', 'msg' => $msg,'pay_id'=>$this->payInfo->pl_id,'school'=>$school];

}else{
    switch ($result['Status']) {
        case "-1" :
            $msg = "اطلاعات ارسال شده ناقص است.";
            break;
        case "-2" :
            $msg = " IPو یا مرچنت کد پذیرنده صحیح نیست.";
            break;
        case "-3" :
            $msg = "با توجه به محدودیت های شاپرک امکان پرداخت با رقم درخواست شده میسر نمی باشد.";
            break;
        case "-4" :
            $msg = "سطح تایید پذیرنده پایین تر از سطح نقره ای است.";
            break;
        case "-11" :
            $msg = "ﺩﺭﺧﻮﺍﺳﺖ ﻣﻮﺭﺩ ﻧﻈﺮ ﻳﺎﻓﺖ ﻧﺸﺪ.";
            break;
        case "-12" :
            $msg = "ﺍﻣﻜﺎﻥ ﻭﻳﺮﺍﻳﺶ ﺩﺭﺧﻮﺍﺳﺖ ﻣﻴﺴﺮ ﻧﻤﻲ ﺑﺎﺷﺪ.";
            break;
        case "-21" :
            $msg = "ﻫﻴﭻ ﻧﻮﻉ ﻋﻤﻠﻴﺎﺕ ﻣﺎﻟﻲ ﺑﺮﺍﻱ ﺍﻳﻦ ﺗﺮﺍﻛﻨﺶ ﻳﺎﻓﺖ ﻧﺸﺪ.";
            break;
        case "-22" :
            $msg = "ﺗﺮﺍﻛﻨﺶ ﻧﺎ ﻣﻮﻓﻖ ﻣﻲﺑﺎﺷﺪ.";
            break;
        case "-33" :
            $msg = "ﺭﻗﻢ ﺗﺮﺍﻛﻨﺶ ﺑﺎ ﺭﻗﻢ ﭘﺮﺩﺍﺧﺖ ﺷﺪﻩ ﻣﻄﺎﺑﻘﺖ ﻧﺪﺍﺭﺩ.";
            break;
        case "-34" :
            $msg = "ﺳﻘﻒ ﺗﻘﺴﻴﻢ ﺗﺮﺍﻛﻨﺶ ﺍﺯ ﻟﺤﺎﻅ ﺗﻌﺪﺍﺩ ﻳﺎ ﺭﻗﻢ ﻋﺒﻮﺭ ﻧﻤﻮﺩﻩ ﺍﺳﺖ";
            break;
        case "-40" :
            $msg = "ﺍﺟﺎﺯﻩ ﺩﺳﺘﺮﺳﻲ ﺑﻪ ﻣﺘﺪ ﻣﺮﺑﻮﻃﻪ ﻭﺟﻮﺩ ﻧﺪﺍﺭﺩ.";
            break;
        case "-41" :
            $msg = "اطلاعات ارسال شده مربوط به AdditionalData غیر معتبر می باشد.";
            break;
        case "-42" :
            $msg = "مدت زمان معتبر طول عمر شناسه پرداخت باید بین 30 دقیقه تا 45 روز می باشد.";
            break;
        case "-54" :
            $msg = "درخواست مورد نظر آرشیو شده است.";
            break;
        default :
            $msg = "خطای نامشخص";
            break;

    }
    $this->paymentLog($this->payInfo->pl_id, $result, $this->payInfo->pl_status);

    $this->ChangePayStatus($this->payInfo, \app\models\PayLog::STATUS_BANK_BACK_FAILURE);

    $resulPayment = ['type' => 'danger', 'msg' => $msg,'pay_id'=>$this->payInfo->pl_id];
}
