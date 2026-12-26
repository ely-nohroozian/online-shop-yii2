<?php

namespace frontend\controllers;

use common\components\shop\BascketComponent;
use common\components\Sms;
use common\models\general\ContactUs;
use common\models\product\ProductRequested;
use common\models\user\UserRefer as UserReferModel;
use common\models\LoginFormAdmin;
use common\models\product\ProductSearch;
use common\models\User;
use frontend\models\ResendVerificationEmailForm;
use frontend\models\VerifyEmailForm;
use Yii;
use yii\base\InvalidArgumentException;
use yii\helpers\Url;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\LoginForm;
use frontend\models\PasswordResetRequestForm;
use frontend\models\ResetPasswordForm;
use frontend\models\SignupForm;
use frontend\models\ContactForm;
use yii\web\Request;

/**
 * Site controller
 */
class SiteController extends MainController
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout', 'signup' , 'confirm-sms'],
                'rules' => [
                    [
                        'actions' => ['signup' , 'confirm-sms'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
//            'verbs' => [
//                'class' => VerbFilter::className(),
//                'actions' => [
//                    'logout' => ['post'],
//                ],
//            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'common\components\form\CaptchaAction',
                'fixedVerifyCode' => '1234',
            ],
        ];
    }



    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Logs in a user.
     *
     * @return mixed
     */

    public function actionLogin(){

        $this->layout = "login-layout";


//        if(!Yii::$app->user->isGuest){
//            $request = new Request(['url' => parse_url(\Yii::$app->request->referrer, PHP_URL_PATH)]);
//            $url = \Yii::$app->urlManager->parseRequest($request);
//            list($controller, $actionID) = \Yii::$app->createController($url[0]);
//            $redirect =  Yii::$app->homeUrl;
//            if($controller->id != 'site' &&  $actionID != "login" ){
//                $redirect =  \Yii::$app->request->referrer;
//            }
//            return $this->redirect($redirect);
//        }


        $SignupForm = new SignupForm();
//        $model->scenario = $model::SCENARIO_STEP_SEND_SMS;
        $LoginForm = new LoginForm();
        $LoginForm->scenario = LoginForm::SCENARIO_LOGIN;


//        if ($SignupForm->load(Yii::$app->request->post())) {
//            $exists = User::findOne(['username' => $SignupForm->username]);
//
//            if(!empty($exists)){
//                if(Sms::sendActivationCode($SignupForm->username)){
//                    Yii::$app->session->set('mobile' , $SignupForm->username);
//                    return $this->redirect(['site/confirm-sms']);
//                }
//                /*
//                if($exists->status == $exists::STATUS_INACTIVE){
//                    if(Sms::sendActivationCode($SignupForm->username)){
//                        Yii::$app->session->set('mobile' , $SignupForm->username);
//                        return $this->redirect(['site/confirm-sms']);
//                    }else{
//                        $SignupForm->addError('username', 'خطا در ارسال کد تایید');
//                    }
//                }else{
//                    $SignupForm->addError('username', 'این شماره قبلا ثبت شده ');
//                }
//                */
//            }else{
//                if($SignupForm->save()){
//                    Yii::$app->session->set('mobile' , $SignupForm->username);
//                    if(Sms::sendActivationCode($SignupForm->username)){
//                        return $this->redirect(['site/confirm-sms']);
//                    }else{
//                        $SignupForm->addError('username', 'خطا در ارسال کد تایید');
//                    }
//                }
//            }
//        }

//        if ($LoginForm->load(Yii::$app->request->post()) && $LoginForm->login()) {
//            BascketComponent::assignUserFactor();
//            return $this->redirect($LoginForm->referrer??Yii::$app->homeUrl);
//        }


        if ($LoginForm->load(Yii::$app->request->post()) && $LoginForm->validate()) {
            $exist = User::findOne(['username' => $LoginForm->username]);
            if(empty($exist)){
                $SignupForm->username = $LoginForm->username;
                $SignupForm->status = User::STATUS_INACTIVE;
                if(!$SignupForm->save()){
                    var_dump($SignupForm->getErrors());die;
                }
                if(Yii::$app->session->get('user_refer')){
                    $refer = UserReferModel::findOne(['user_id' => $SignupForm->id]);
                    if(empty($refer)){
                        $refer = new UserReferModel();
                        $refer->user_id = $SignupForm->id;
                    }
                    $refer->refer_id = Yii::$app->session->get('user_refer');
                    $refer->active = 0;
                    $refer->save();
                }

            }
            if(Sms::sendActivationCode($LoginForm->username)){
                Yii::$app->session->set('mobile' , $LoginForm->username);
                return $this->redirect(['site/confirm-sms']);
            }
        }

//        $LoginForm->referrer = $LoginForm->referrer??$this->request->referrer;
        return $this->render('login' , compact('LoginForm', 'SignupForm'));
    }


    /**
     * Logs out the current user.
     *
     * @return mixed
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }



    public function actionSignup()
    {
        $this->layout = "login-layout";
        if(!Yii::$app->user->isGuest){
            return $this->goHome();
        }
        $SignupForm = new SignupForm();
//        $model->scenario = $model::SCENARIO_STEP_SEND_SMS;


        if ($SignupForm->load(Yii::$app->request->post())) {
            $exists = User::findOne(['username' => $SignupForm->username]);
            if(!empty($exists)){
                if($exists->status == $exists::STATUS_INACTIVE){
                    if(Sms::sendActivationCode($SignupForm->username)){
                        Yii::$app->session->set('mobile' , $SignupForm->username);
                        return $this->redirect(['site/confirm-sms']);
                    }else{
                        $SignupForm->addError('username', 'خطا در ارسال کد تایید');
                    }
                }else{
                    $SignupForm->addError('username', 'این شماره قبلا ثبت شده ');
                }
            }else{
                if($SignupForm->save()){
                    Yii::$app->session->set('mobile' , $SignupForm->username);
                    if(Sms::sendActivationCode($SignupForm->username)){
                        return $this->redirect(['site/confirm-sms']);
                    }else{
                        $SignupForm->addError('username', 'خطا در ارسال کد تایید');
                    }
                }
            }
        }
        return $this->render('signup' , compact('SignupForm'));

    }

    public function actionConfirmSms()
    {
        $this->layout = "login-layout";
        $model =  SignupForm::findOne(['username' => Yii::$app->session->get('mobile', '-')]);

        if(!Yii::$app->user->isGuest){
            return $this->goHome();
        }

        if(Yii::$app->request->get('resend', false)){
            if(Sms::sendActivationCode($model->username)){
                return $this->redirect(['site/confirm-sms']);

            }
        }

        if(!Yii::$app->session->has('mobile')){
            return $this->render('signup' , compact('model'));
        }



        $model->scenario = $model::SCENARIO_STEP_CONFIRM_SMS;
        if ($model->load(Yii::$app->request->post()) && $model->confirmSms()) {
            $confirmCode = Yii::$app->session->get('confirmCode');
            $mobile = Yii::$app->session->get('mobile');
            $login = new LoginForm();
            $login->username = $mobile ;
            $login->password = $model->password;
            $login->login();
            BascketComponent::assignUserFactor();

            // Active ReferId
            $userRefer = UserReferModel::find()
                ->andWhere(['user_id' => Yii::$app->user->getId()])
                ->andWhere(['active' => 0])
                ->one();
            if(!empty($userRefer)){
                $userRefer->active = 1;
                $userRefer->save();
            }

            return $this->redirect(['site/index']);
        }
        return $this->renderPartial('confirm-sms' , compact('model'));

    }


    public function actionForgetPass(){

        $this->layout = "login";
        $step = Yii::$app->request->post('step', "1");
        if(!Yii::$app->user->isGuest){
            return $this->redirect(Yii::$app->request->referrer);
        }
        $model = new LoginForm();
        switch ($step){
            default:
            case "1":
                $model->scenario = $model::SCENARIO_FORGETPASSWORD;
                break;
            case "2":
                $model->scenario = $model::SCENARIO_FORGETPASSWORD_CONFIRMSMS;
                break;
            case "3":
                $model->scenario = $model::SCENARIO_FORGETPASSWORD_CHANGEPASS;
                break;
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            switch ($step){
                case "1":
                    $user = User::find()->andWhere(['username' => $model->username])->one();
                    if(empty($user)){
                        $model->addError('username', 'نام کاربری یافت نشد');
                    }else{
                        if(Sms::sendActivationCode($model->username)){
//                        if($this->_sendVerifySMS($model->username)){
                            $step = "2";
                        }else{
                            $model->addError('username', 'متاسفانه پیامک ارسال نشد ؛ مجددا تلاش کنید');
                        }
                    }
                    break;
                case "2":
                    if(Sms::Verify($model->username, $model->code)){
                        Yii::$app->session->set('verify-forget', time());
                        $step = "3";
                    }else{
                        $model->addError('code', 'کد وارد شده صحیح نمی باشد ؛');
                    }
                    break;

                case "3":
                    $verifyTime = Yii::$app->session->get('verify-forget', 0);
                    if($verifyTime > strtotime("-5 minute")){
                        $user = User::find()->andWhere(['username' => $model->username])->one();
                        $user->password_hash = \Yii::$app->security->generatePasswordHash($model->password);
                        $user->status =  User::STATUS_ACTIVATE;
                        if ($user->save()) {
                            return $this->redirect(['login']);
                        }
                    }else{
                        return $this->redirect(Url::current());
                    }
                    break;
            }
        }
        $model->referrer = $model->referrer??$this->request->referrer;
        return $this->render('forget-pass' , compact('model', 'step'));
    }


    private function _sendVerifySMS($mobile){
        $code = rand(1000, 9999);
        Yii::$app->session->set('confirmCode' , $code);
        return Sms::Send($code, $mobile);

    }

    private function _isVerifySms($code){
        if($code == Yii::$app->session->get('confirmCode')){
            return true;
        }
        return false;


    }

    public function actionAbout(){
        return $this->render('about');
    }

    public function actionComplaint(){
        $request = new ProductRequested();

        if($request->load(Yii::$app->request->post())){
            if(!Yii::$app->user->isGuest){
                $request->user_id = Yii::$app->user->id;
            }
            Yii::$app->session->setFlash('success', 'شکایت  شما با موفقیت ثبت شد');
            return $this->redirect(['complaint']);

//            if($request->save()){
//            }
        }
        return $this->render('complaint', ['model' => $request]);
    }

    public function actionAboutus(){
        return $this->actionAbout();
    }


    public function actionPolicies(){
        return $this->render('policies');
    }


    public function actionContactus(){
        return $this->render('contactus');
    }

    public function actionContactExpert(){
        $this->layout = 'main-blank';

        if(Yii::$app->request->isPost){
            $contact = new ContactUs();
            if(!Yii::$app->getUser()->isGuest){
                $contact->user_id = Yii::$app->getUser()->getId();
            }
            $contact->title = "ارتباط با کارشناس";
            $message = $contact->body = Yii::$app->request->post('body', '');
            $message .= $contact->body = Yii::$app->request->post('name', '');
            $contact->body = $message;
            $contact->mobile = Yii::$app->request->post('mobile');
            $contact->created_at = time();
            if($contact->save()){
                Yii::$app->session->setFlash('success', Yii::t('app', 'اطلاعات با موفقیت ارسال شد'));
                return $this->redirect(['site/contact-expert']);

            }
        }
        return $this->render('contact-expert');
    }


    public function actionFriends(){
        return $this->render('friends');
    }

}
