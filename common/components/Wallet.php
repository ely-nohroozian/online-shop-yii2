<?php

namespace common\components;

use Carbon\Carbon;
use common\models\user\UserWallet;
use common\models\user\UserWalletLog;
use yii\helpers\Url;
use common\settings\Shop as ShopSetting;

class Wallet
{

    protected $userId;
    /**
     * @var UserWallet|null
     */
    private $wallet;

    public function __construct($userId)
    {
        $this->userId = $userId;
        $this->wallet = UserWallet::findOne(['user_id' => $this->userId]);
    }

    public function getCredit(){
        
        $credit = 0;
        if(!empty($this->wallet)){
            $credit = $this->wallet->wallet_amount;
        }
        return $credit;

    }
    
    public function getExpireDate(){
        ShopSetting::getConfig('twitter');
    }

    public function calc(){
        $createdAt = Carbon::now()->subDays(self::PeriodDays());

        $wallet = UserWalletLog::find()
            ->where(['wallet_id' =>  $this->wallet->id])
            ->andWhere(['created_at', '>=', $createdAt->getTimestamp()])
            ->all();
        ;
        $amount = 0;
        foreach ($wallet as $value){
            if($value->type == UserWalletLog::TYPE_INCREASE){
                $amount += $value->amount;
            }else{
                $amount -= $value->amount;
            }
        }

        $this->wallet->wallet_amount = ($amount>0)?$amount:0;
        $this->save();
        return $this->wallet->wallet_amount;


    }

    public static function sendSms($walletId){


        $walletComponent = (new self($walletId));
        $amount = $walletComponent->calc();
        $getRemindedDay = $walletComponent->getRemindedDay();
        $wallet = UserWallet::findOne(['id' => $walletId]);

        $text = $wallet->user->name ." عزیز"."\n";
        $text .= "با تشکر از انتخاب شما ؛ موجودی کیف شما  : ".number_format($amount)." ریال می باشد "."\n";
        $text .= " فرصت استفاده تا ". $getRemindedDay . " روز دیگر می باشد "."\n";
        $text .= "فروشگاه ایرنترنتی ما";

    }

    public function getRemindedDay()
    {
        $createdAt = Carbon::now()->subDays(self::PeriodDays());
        $wallet = UserWalletLog::find()
            ->where(['wallet_id' =>  $this->wallet->id])
            ->andWhere(['>=', 'created_at', $createdAt->toTimeString()])
            ->orderBy('created_at asc')
            ->one();
        if(!empty($wallet)){
            return Carbon::now()->diffInDays(Carbon::createFromTimestamp($wallet->created_at));
        }
        return 0;
    }

    public static function PeriodDays(){
            return ShopSetting::getConfig('wallet_expiration_period')??30;
    }


    public static function getSendSMSDay(){
        return self::PeriodDays() - 5;
    }

}