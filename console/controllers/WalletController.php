<?php

namespace console\controllers;

use Carbon\Carbon;
use common\components\Wallet as WalletComponent;
use common\models\user\UserWalletLog;
use yii\console\Controller;


class WalletController extends Controller
{

    public function actionSendSms()
    {
        $startDate = Carbon::now()->subDays(WalletComponent::getSendSMSDay())->startOfDay()->getTimestamp();
        $endDate = Carbon::now()->subDays(WalletComponent::getSendSMSDay())->endOfDay()->getTimestamp();
        $wallets = UserWalletLog::find()
            ->where(['>=', 'created_at', $startDate])
            ->andWhere(['<=', 'created_at', $endDate])
            ->andWhere(['type' => UserWalletLog::TYPE_INCREASE])
            ->groupBy('wallet_id')
            ->all();
        foreach ($wallets as $wallet){
            WalletComponent::sendSms($wallet->wallet_id);
        }
    }

}


