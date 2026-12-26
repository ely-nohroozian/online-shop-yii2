<?php
return [
    'merchant_id' => getenv('ZARINPAL_MERCHANT_ID'),
    'callback_url' => 'http://site.com/payment/verify',
    'testing' => false, // if you are testing zarinpal set it true, else set to false
];