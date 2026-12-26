<?php

namespace common\components;

use common\models\group\GroupAdmins;
use common\models\log\ErrorLog;
use phpDocumentor\Reflection\Types\Self_;
use Yii;
use \yii\db\ActiveRecord;
use yii\helpers\Html;

class Payment
{

    public $merchant_id;
    public $callback_url;
    public $testing = false;
    private $_status;
    private $_authority;
    private $_ref_id;

    public static function request($factorId){


    }


}
