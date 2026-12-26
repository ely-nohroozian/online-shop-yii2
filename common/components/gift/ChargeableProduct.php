<?php

namespace common\components\gift;

use common\components\shop\ProductComponent;
use \common\models\User;
use \common\models\buy\Factor;
use common\models\user\UserWallet;
use \common\models\user\UserWalletLog;
use common\models\user\UserRefer as UserReferModel;
use yii\log\Logger;

class ChargeableProduct extends GiftAbstract implements GiftInterface
{

    public function fire(array $options = [])
    {
        $logger = new Logger();

        $logger->log('START chargable gift' , Logger::LEVEL_INFO);
        if (isset($options['factor_id'])) {
            $factor = Factor::find()
                ->andWhere(['=', 'id', $options['factor_id']])
                ->andWhere(['=', 'user_id', \Yii::$app->user->getId()])
                ->one();
            if (date('Y-m-d', $factor->updated_at) === date('Y-m-d')) {
                $walletModel = UserWallet::findOne(['user_id' => \Yii::$app->user->getId()]);
                if (empty($walletModel)) {
                    $walletModel = new UserWallet();
                    $walletModel->user_id = \Yii::$app->user->getId();
                }


                $charge = 0;
                $carts = $factor->carts;
                if (is_array($carts)) {
                    foreach ($carts as $cart) {
                        $productComponent = new ProductComponent($cart->product);
                        if ($productComponent->isChargable()) {
                            $charge += (int)$productComponent->getChargePrice();
                        }
                    }
                }

                $logger->log('try to charge '.$charge, Logger::LEVEL_INFO);

                if ($charge > 0) {
                    $walletModel->wallet_amount = ((int)$walletModel->wallet_amount) + $charge;
                    if ($walletModel->save()) {
                        $logger->log('Saved' , Logger::LEVEL_INFO);
                        $walletLog = new UserWalletLog();
                        $walletLog->user_id = \Yii::$app->user->getId();
                        $walletLog->wallet_id = $walletModel->id;
                        $walletLog->type = UserWalletLog::TYPE_INCREASE;
                        $walletLog->category = UserWalletLog::CATEGORY_CHARGEABLE_PRODUCT;
                        $walletLog->amount = $charge;
                        $walletLog->save();
                    }
                }


            }
        }
    }

}