<?php

namespace frontend\controllers;

use common\models\buy\Factor;
use common\models\buy\FactorSearch;
use common\models\Ideas;
use common\models\PassForm;
use common\models\product\Product;
use common\models\product\ProductSearch;
use common\models\RequirementSearch;
use common\models\Requirement;
use common\models\ideas\Requirement as IdeasRequirement;
use common\models\User;
use common\models\user\UserFavorite;
use common\models\user\UserWallet;
use common\models\UserSearch;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\Url;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Response;

/**
 * Site controller
 */
class UserController extends MainController
{
    public $layout = "panel-layout";
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout', 'signup', 'index', 'fav-list', 'update-profile'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout', 'index', 'fav-list', 'update-profile'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        if ($action->id == 'del-fav') {
            Yii::$app->request->enableCsrfValidation = false;
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        
        $user = User::findOne(['id' => Yii::$app->user->getId()]);
        $userFavorites = UserFavorite::find()->andWhere(['user_id' => Yii::$app->user->getId()])->limit(3)->all();
        return $this->render('index', compact('user', 'userFavorites'));
    }

    public function actionChangePass()
    {
        $model = new PassForm();
        $model->referrer = $model->referrer ?? $this->request->referrer;

        if ($model->load(Yii::$app->request->post()) && $model->changePass()) {
            Yii::$app->session->setFlash('success', ' با موفقیت ذخیره شد');
            return $this->redirect($model->referrer ?? Yii::$app->homeUrl);
        } else {
            $msg = $model->getErrors();
            return $this->render('change-pass', compact('model', 'msg'));
        }


        return $this->render('change-pass', compact('model'));
    }

    public function actionUpdateProfile()
    {
        
        $model = User::findOne(['id' => Yii::$app->user->getId()]);
        $model->scenario = $model::SCENARIO_UPDATE_PROFILE;
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', ' با موفقیت ذخیره شد');
            return $this->render('update-profile', compact('model'));
        }
        return $this->render('update-profile', compact('model'));


    }

    public function actionFavorite()
    {
        $return = false;
        $errorMessage = "";
        \Yii::$app->response->format = Response::FORMAT_JSON;
        $postedData = Yii::$app->request->post();

        if (Yii::$app->user->isGuest) {
            $return = false;
            $errorMessage = "ابتدا عضو سایت شوید";
            return ['status' => $return, 'message' => $errorMessage];
        }
        $product = Product::findOne(['id' => $postedData['_productId']]);
        if ($product) {
            try {
                $fav = UserFavorite::findOne(['user_id' => Yii::$app->user->getId(), 'product_id' => $postedData['_productId']]);
                if ($fav) {
                    $fav->delete();
                    $errorMessage = 'del';
                    $return = true;
                } else {
                    $fav = new UserFavorite();
                    $fav->user_id = Yii::$app->user->getId();
                    $fav->product_id = $postedData['_productId'];
                    $fav->time = time();
                    $fav->save();
                    $errorMessage = 'add';
                    $return = true;
                    return ['status' => $return, 'message' => $errorMessage];
                }
            } catch (\Exception $e) {
                $errorMessage = $e->getMessage();
                $return = false;
                return ['status' => $return, 'message' => $errorMessage];
            }
        }

        if (Yii::$app->request->isAjax) {
            return ['status' => $return, 'message' => $errorMessage];
        } else {
            return $this->redirect(Yii::$app->request->referrer ?: Yii::$app->homeUrl);
        }
    }

    public function actionDelFav()
    {
        if (Yii::$app->request->isAjax) {
            \Yii::$app->response->format = Response::FORMAT_JSON;
            $postedData = Yii::$app->request->post();
            $fav = UserFavorite::findOne(['user_id' => Yii::$app->user->getId(), 'id' => $postedData['_favId']]);
            if ($fav) {
                $fav->delete();
                return true;
            }
        }
    }

    public function actionFavList()
    {

        $favs = UserFavorite::find()->where(['user_id' => Yii::$app->user->getId()]);
        $dataProvider = new ActiveDataProvider(['query' => $favs]);
        return $this->render('fav-list', compact('dataProvider'));

    }

    public function actionOrders()
    {
        
        $searchModel = new FactorSearch();
        $params = Yii::$app->request->queryParams;
        $params['FactorSearch']['shop_id'] = yii::$app->shop->getId();
        $params['FactorSearch']['user_id'] = yii::$app->user->getId();
        $dataProvider = $searchModel->search($params);
        return $this->render('orders', compact('dataProvider', 'searchModel'));
    }

    public function actionProfileImage(){
        $user = User::findOne(Yii::$app->user->id);
        if(Yii::$app->request->isPost){
            $user->updated_at = time();
            // avatar save in afterSave in model
            $user->save();
        }
    }

    public function actionLogout(){
        $this->redirect(['site/logout']);
    }

    public function actionFriend($id){
        if(Yii::$app->user->isGuest){
            Yii::$app->session->set('user_refer', $id);
        }
        return $this->redirect(['site/index']);
    }

    private function getUserCredit(){
        $wallet = UserWallet::findOne(['user_id' => Yii::$app->user->getId()]);
        $url = Url::to(['user/wallet'], 'https');
        $data = ['url' => $url];
        if(empty($wallet)){
            $data['credit'] = number_format($wallet->wallet_amount);
        }else{
            $data['credit'] = 0;
        }

    }
}
