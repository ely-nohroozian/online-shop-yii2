<?php
namespace backend\controllers;

use common\models\LoginFormAdmin;
use common\models\SignupForm;
use common\models\Sms;
use common\models\User;
use Yii;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\LoginForm;
use yii\web\Response;

/**
 * Site controller
 */
class SiteController extends MainController
{
    /**
     * {@inheritdoc}
     */
    public function behaviors2()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['login', 'error' , 'signup'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['get'],
                ],
            ],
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
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->redirect(['dashboard/index']);
        return $this->render('index');
    }

    /**
     * Login action.
     *
     * @return string
     */
    public function actionLogin()
    {

        $this->layout = 'login';

        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginFormAdmin();


        $verify = false;
        if ($model->load(Yii::$app->request->post())) {

            if(empty($model->password)){
                $sendCode = \common\components\Sms::sendActivationCode($model->username);
                if ($sendCode) {
                    $verify = true;
                }
            }else {
//                var_dump(\common\components\Sms::Verify($model->username, $model->password));
//                die;
                if (\common\components\Sms::Verify($model->username, $model->password)) {
                    $user = User::find()->where(['username' => $model->username])->one();
                    Yii::$app->user->login($user);
                    return $this->redirect(['dashboard/index']);
                }
            }
        }

            $model->password = '';
            return $this->render('login', [
                'model' => $model,
                'verify' => $verify
            ]);

    }

    /**
     * Logout action.
     *
     * @return string
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->redirect(['site/login']);
    }

    public function actionSignup()
    {
        $this->layout = '//login';

        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post())) {
            $user = new User();
            $user->username = $model->username;
            $user->password_hash = Yii::$app->security->generatePasswordHash($model->password);
            $user->role = User::ROLE_USER;
            $user->status = User::STATUS_INACTIVE;
            $user->created_at = time();
            $user->auth_key = Yii::$app->security->generateRandomString();
            $user->name = $model->name;
            $user->family = $model->family;
            if($user->save()){
                $loginForm = new LoginForm();
                $loginForm->username = $model->username;
                $loginForm->password = $model->password;

                if ($loginForm->login()) {
                    return $this->goHome();
                }
            }else{
                var_dump($user->getErrors());die;
            }



        }else{
            return $this->render('signup', [
                'model' => $model,
            ]);
        }

    }
}
