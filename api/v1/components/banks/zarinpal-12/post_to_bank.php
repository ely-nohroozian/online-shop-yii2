<?php
use common\models\Main;
$url = 'https://www.zarinpal.com/pg/StartPay/'.$this->zarinpal_authority.'/ZarinGate';
//change status
$this->ChangePayStatus($this->payInfo, \api\v1\models\payment\PayLog::STATUS_BANK_WAITING);

echo $url;
 ?>
