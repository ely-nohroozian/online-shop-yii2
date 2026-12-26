<?php
namespace common\components\gift;

use \common\models\User;
use \common\models\buy\Factor;
use common\models\user\UserWallet;
use \common\models\user\UserWalletLog;
use common\models\user\UserRefer as UserReferModel;
class UserRefer extends GiftAbstract implements GiftInterface
{

    private $_amount = 1000000;

//    public function run(User $user,User $userRefer){
//        $this->addEvent($user->id, self::class, [
//            'refer_id' => $userRefer->id,
//            'on' =>
//        ]);
//    }

     public function fire(array $options = []){
         $userRefer = UserReferModel::findOne(['user_id' => \Yii::$app->user->getId()]);
         if(!empty($userRefer)){
            $count = Factor::find()
                ->andWhere(['=', 'status', Factor::STATUS_COMPLETED])
                ->andWhere(['=', 'user_id', $userRefer->refer_id ])
                ->count();
            if($count == 1){
                $walletModel = UserWallet::findOne(['user_id' => \Yii::$app->user->getId()]);
                if(empty($walletModel)){
                    $walletModel = new UserWallet();
                    $walletModel->user = \Yii::$app->user->getId();
                }
                $walletModel->wallet_amount = ((int) $walletModel->wallet_amount) + $this->_amount;
                if($walletModel->save()){
                    $walletLog = new UserWalletLog();
                    $walletLog->user_id = \Yii::$app->user->getId();
                    $walletLog->wallet_id = $walletModel->id;
                    $walletLog->type  = UserWalletLog::TYPE_INCREASE;
                    $walletLog->category = UserWalletLog::CATEGORY_REFER;
                    $walletLog->amount = $this->_amount;
                    $walletLog->save();
                }
            }
         }
     }

}