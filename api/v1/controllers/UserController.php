<?php

namespace api\v1\controllers;

use common\components\FileManager;
use common\components\JwtComponent;
use common\components\ErrorLogger;
use common\components\Security;
use common\components\shop\Credit;
use common\components\shop\ProductComponent;
use common\components\Sms;
use common\components\Wallet;
use common\models\buy\Factor;
use common\models\log\ErrorLog;
use common\models\product\ProductBookmark;
use common\models\product\ProductSearch;
use common\models\User;
use common\components\ReturnStatus;

use common\models\user\DeviceToken;
use common\models\user\UserProfile;
use common\models\user\UserRefer as UserReferModel;
use common\models\user\UserWallet;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\JsExpression;
use yii\web\UploadedFile;


class UserController extends MainController
{

    protected $loginedActions = ['SendFcmToken', 'profile', 'update-profile','upload-profile-pic', 'calculate-credit', 'bookmark'];


    public function actionAuthenticate()
    {
        if (empty($this->bodyParams['mobile'])) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES , ['mobile']);
        }

        if (!$this->validateMobile($this->bodyParams['mobile'])) {
            return ReturnStatus::failed(ReturnStatus::INVALID_MOBILE_FORMAT);
        }

        $user = User::find()->where(['username' => $this->bodyParams['mobile']])->one();

        if (!empty($user)) {
            if (!Sms::sendActivationCode($user->username)) {
                ErrorLogger::model($user,  ErrorLog::PLATFORM_API);
                return ReturnStatus::failed(ReturnStatus::SMS_VERIFY_TIMEOUT , $user->getErrors());
            } else {
                return ReturnStatus::success();
            }

        } else {
            // signup
            $newUser = new User();
            if ($newUser->signup($this->getBodyParam('mobile')) == false) {
                return ReturnStatus::failed(ReturnStatus::ERROR_NOT_SAVED , $newUser->getErrors());
            } else {
                if(Sms::sendActivationCode($this->getBodyParam('mobile'))){
                    return ReturnStatus::success();
                }else{
                    return ReturnStatus::failed(ReturnStatus::SMS_NOT_SENT , 'SMS not sent');
                }
            }
        }


    }

    public function actionInit(){


//        if(Yii::$app->user->isGuest){
            return ReturnStatus::success([
                'jwt_token' => Yii::$app->user->generateGuestToken()
            ]);
//        }else{
//            return ReturnStatus::success([]);
//        }
    }
    public function actionLogin()
    {

        if (empty($this->bodyParams['mobile']) || empty($this->bodyParams['code'])) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES , ['mobile' , 'code']);
        }


        if (!$this->validateMobile($this->bodyParams['mobile'])) {
            return ReturnStatus::failed(ReturnStatus::INVALID_MOBILE_FORMAT );
        }

        $user = User::find()->where(['username' => $this->bodyParams['mobile']])->one();
        if (empty($user)) {
            return ReturnStatus::failed(ReturnStatus::USER_NOT_FOUND);
        }

        $userStatus = $user->status;
        if (SMS::Verify($user->username, $this->bodyParams['code'])) {
            /**
             * @todo  Login return false;
             */
            Yii::$app->user->login($user);
//            if(Yii::$app->user->login($user))
            {
                $token = Yii::$app->user->getToken();
                if (!empty($token)) {
                    $data = [
                        'jwt_token' => $token
                    ];
                    if($userStatus == User::STATUS_INACTIVE){
                        $data['is_register'] = true;
                    }
                    return ReturnStatus::success( $data);
                }
                return ReturnStatus::failed(ReturnStatus::FAILED, "توکن کاربر ساخته نشد");
            }
//            else{
//                return ReturnStatus::failed(ReturnStatus::FAILED, "مشکل در ورود ");
//            }
        } else {
            return ReturnStatus::failed(ReturnStatus::WRONG_CODE);

        }

    }

    public function actionSendRefer(){
        $user = User::findOne(['id' => \Yii::$app->user->getId()]);
        $mobile  = $this->bodyParams['mobile'];
        $text =  "دوست عزیز  " ."\n" ."دوست شما ؛ آقا/خانم " . ($user->name. " ". $user->family) . " شما را دعوت کرده تا از فروشگاه ما دیدن کنید ؛" ."\n" . "لینک مشاهده : " ."\n";
        Sms::Send($mobile, $text);
        return ReturnStatus::success();
    }

    public function actionSetRefer(){
        $user = User::findOne(['id' => \Yii::$app->user->getId()]);
        $referUserId = (int) substr($this->bodyParams['refer_code'], 2) ;
        $referUser = User::findOne(['id' => $referUserId]);

        if (empty($user)) {
            return ReturnStatus::failed(ReturnStatus::NOT_FOUND);
        }

        if (empty($referUser)) {
            return ReturnStatus::failed(ReturnStatus::INVALID_REFER_CODE);
        }


        $refer = new UserReferModel();
        $refer->user_id = $user->id;
        $refer->refer_id = $referUser->id;
        $refer->active = 1;
        $refer->save();
        return ReturnStatus::success();
    }

    public function actionSendFcmToken()
    {

        if (empty($this->bodyParams['device_id']) || empty($this->bodyParams['device_model']) || empty($this->bodyParams['firebase_token'])) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES , ['device_id' , 'device_model' , 'firebase_token']);
        }

        $model = new DeviceToken();
        $model->device_id = $this->bodyParams['device_id'];
        $model->device_model = $this->bodyParams['device_model'];
        $model->firebase_token = $this->bodyParams['firebase_token'];
        $model->user_id = \Yii::$app->user->getId();
        $model->jwt_token = Yii::$app->user->getToken();
        $model->created_at = time();
        $model->status = DeviceToken::STATUS_ACTIVATE;
        if($model->save()){
            return ReturnStatus::success();
        }else{
            return ReturnStatus::failed(ReturnStatus::ERROR_NOT_SAVED , $model->getErrors());
        }



    }



    public function actionUpdateProfile()
    {

        $user = User::findOne(['id' => \Yii::$app->user->getId()]);
        if (empty($user)) {
            return ReturnStatus::failed(ReturnStatus::NOT_FOUND);
        }
        if (empty($this->bodyParams['name']) || empty($this->bodyParams['family']) ) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES , ['name' , 'family' ]);
        }


        if(!empty($user->profile)){
            $profile  = $user->profile;
        }else{
            $profile = new UserProfile();
            $profile->user_id = $user->id;
            $profile->birthday =  Security::filterString($this->bodyParams['birthday']??"");
            $profile->company_name = Security::filterString($this->bodyParams['company_name']??"");
            $profile->tel = Security::filterString($this->bodyParams['tel']??"");
        }

        $user->name = Security::filterString($this->bodyParams['name']??"");
        $user->family = Security::filterString($this->bodyParams['family']??"");
        $user->username = Security::filterString($this->bodyParams['username']);
        if ($user->save() && $profile->save()) {
            return ReturnStatus::success();
        } else {
            ErrorLogger::model($user,  ErrorLog::PLATFORM_API);
            return ReturnStatus::failed(ReturnStatus::ERROR_NOT_SAVED, $user->getErrors());
        }
    }

    public function actionProfile()
    {
       $data = [];
        $user = User::findOne(['id' => Yii::$app->user->getId()]);
        if (empty($user)) {
            return ReturnStatus::failed(ReturnStatus::NOT_FOUND);
        } else {
            /**
             * @var $profile UserProfile
             */
            $profile = new \stdClass();
            if(!empty($user->profile)){
                $profile = $user->profile;
            }
            $data = [
                "name" => Html::encode($user->name),
                "family" => Html::encode($user->family),
                "company" => Html::encode($profile->company_name??""),
                "tel" => Html::encode($profile->tel??""),
                "birthday" => (Yii::$app->jdate->date("Y-m-d", $profile->birthday??time())),
//                "postal_code" => Html::encode($user->postal_code),
//                "phone" => Html::encode($user->phone),
//                "address" => Html::encode($user->address),
                "username" => Html::encode($user->username),
                "image" => "".$user->getAvatarImage()."?".rand(1,100),
                "credit" => "اعتبار شما خالیست",
                "wallet_url" => "https://www.example.com/?wallet=".rand(1000,20000),
                'refer_code' => 'rf_'.$user->id,

            ];
            return ReturnStatus::success( $data);
        }
    }

    public function actionUploadProfilePic()
    {

        if (empty($_FILES['profile_pic'])) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES , ['profile_pic']);

        }

        $image = UploadedFile::getInstanceByName('profile_pic');
        if(!empty($image)){
            FileManager::uploadWithoutCollection($image, Yii::$app->user->getId(), 'user_avatar' );
        }
        return ReturnStatus::success([]);



        //check file valdiations size /extension / mime_type
        if (FileComponent::validateFileSize($_FILES['profile_pic'], File::SIZE_NATIONAL_CARD_LIMIT)) {
            return ReturnStatus::failed(ReturnStatus::LARGE_FILE, "profile_pic");
        }
        if (!FileComponent::validateFileExtension($_FILES['profile_pic'], File::TYPE_IMAGE)) {
            return ReturnStatus::failed(ReturnStatus::WRONG_FORMAT, "profile_pic");
        }
        if (!FileComponent::validateFileMimeType($_FILES['profile_pic'], File::TYPE_IMAGE)) {
            return ReturnStatus::failed(ReturnStatus::INVALID_MIME_TYPE, "profile_pic");
        }


    }



    public function actionCalculateCredit(){

        return ReturnStatus::success(Credit::calculate());

    }


    public function actionBookmark($page = 1){

        $bookmark = ProductBookmark::find()->andWhere(['user_id' => Yii::$app->user->getId()])->indexBy('product_id')->all();

        if(empty($bookmark)){
            return ReturnStatus::success([]);
        }
        $page--;
//        $params = Yii::$app->request->
        $searchModel = new ProductSearch();
        $params = ['ProductSearch' => ['id' => array_keys($bookmark)]];
        $dataProvider = $searchModel->search($params);
        $dataProvider->pagination->page = $page;

        $data = [];
        foreach ($dataProvider->getModels() as $model){
            $prodct = new ProductComponent($model);
            $data[] = $prodct->getSummary();
        }
        return ReturnStatus::success($data);



    }


    public function actionWallet(){
        $url = Url::to(['user/wallet'], 'https');
        $data = [
            'url' => $url,
            'credit' => (new Wallet(Yii::$app->user->getId()))->getCredit(),
            ];

        return ReturnStatus::success($data);

    }

    public function actionIslogin(){
        if(Yii::$app->user->isGuest){
            return ReturnStatus::success(
                ['islogin' => false]
            );
        }else{
            return ReturnStatus::success(
                ['islogin' => true]
            );
        }
    }

    public function actionWalletDetail(){
        $wallet = (new Wallet(Yii::$app->user->getId()));
        $data = [];
        if($wallet->getCredit() > 0){
            $credit = [
                'id' => 1,
                'code' => 1,
                'price' => $wallet->getCredit(),
                'date' => \Yii::$app->jdate->date("Y/m/d H:s"),
                'created_at' => time(),
                'status' => Factor::STATUS_COMPLETED,
                'status_title' => "معتبر",
            ];
            if($wallet->getRemindedDay() == 0){
               $credit['status_title'] = "اتمام اعتبار";
                $credit['status'] =  Factor::STATUS_CANCELLED;
            }
            $data[] = $credit;
        }

//        $data[] = [
//            'id' => rand(10, 10000),
//            'code' => rand(10, 10000) + 65324,
//            'price' => rand(200, 300) * 100,
//            'date' => \Yii::$app->jdate->date("Y/m/d H:s"),
//            'created_at' => time(),
//            'status' => Factor::STATUS_CANCELLED,
//            'status_title' => "اتمام اعتبار",
//        ];
        return ReturnStatus::success($data);
    }
}
