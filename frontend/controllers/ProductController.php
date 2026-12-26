<?php


namespace frontend\controllers;


use common\components\instagram\Scraper;
use common\components\shop\ProductComparison;
use common\components\shop\ProductComponent;
use common\models\Category;
use common\models\product\Product;
use common\models\product\ProductComments;
use common\models\product\ProductQuestions;
use common\models\product\ProductQuestionsScore;
use common\models\product\ProductRequested;
use common\models\product\ProductSearch;
use common\models\product\Wholesale;
use common\models\product\WholesaleProduct;
use common\models\property\ProductPropertyAssign;
use common\models\user\product\ProductAlert;
use common\models\user\UserFavorite;
use Yii;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;

class ProductController extends MainController
{
    public function actions()
    {
        return [
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                // 'fixedVerifyCode' => "".rand(10000,99999),
                //Background color
                'backColor' => 0x000000,
                //Maximum number of displays
                'maxLength' => 4,
                //Minimum number of displays
                'minLength' => 4,
                //Spacing
                'padding' => 2,
                //Height
                'height' => 30,
                //Width
                'width' => 85,
                //Font color
                'foreColor' => 0xffffff,
                //Set character offset
                'offset' => 4,
            ],
        ];
    }

    public function actionIndex()
    {


        $searchModel = new ProductSearch();
//            $params = array_merge(Yii::$app->request->post(), Yii::$app->request->queryParams);
        if (Yii::$app->request->isPost) {
            $params = Yii::$app->request->post();
        } else {
            $params = Yii::$app->request->queryParams;
        }
        $params['ProductSearch']['shop_id'] = yii::$app->shop->getId();

        $dataProvider = $searchModel->search($params);

//        var_dump($dataProvider->query->createCommand()->getRawSql());die;
        return $this->render('index', compact('dataProvider', 'searchModel'));

    }

    public function actionView($id)
    {

//        $instagram = new Scraper('mod_zanoone_like');
//        var_dump($instagram->getImageMedia());
//        die;
        $isFav = false;

        $model = Product::findOne(['id' => $id]);
        $model->updateCounters(['visit_count' => 1]);
        $varientsProperties = ProductPropertyAssign::find()
            ->select(['property_id'])
            ->indexBy('property_id')
            ->where(['product_id' => $id, 'is_varient' => 1])
            ->groupBy(['property_id'])
            ->all();
        $varients = array_keys($varientsProperties);

        $category = [];
        $this->getCategoryBread($model->category, $category);
        $category = array_reverse($category);
        $this->view->params['breadcrumbs'] = $category;
        $this->view->params['breadcrumbs'][] = $model->name;

        if (!Yii::$app->user->isGuest) {
            $fav = UserFavorite::findOne(['user_id' => Yii::$app->user->getId(), 'product_id' => $id]);
            if (!empty($fav)) {
                $isFav = true;
            }
        }


        return $this->render('view', ['model' => new ProductComponent($model), 'varients' => $varients, 'isFav' => $isFav]);
//        compact('model', 'varients','isFav'));
    }

    /**
     * @param $category Category
     * @param $bread Array
     */
    private function getCategoryBread($category, &$bread)
    {
        if (!empty($category)) {
            $bread[] = ['label' => $category->name, 'url' => ['product/list', 'category_id' => $category->id]];
            if (!empty($category->parent)) {
                $this->getCategoryBread($category->parent, $bread);
            }
        }

    }

    public function actionAlertMe($product_id)
    {
        Yii::$app->response->format = Yii::$app->response::FORMAT_JSON;

        if (!Yii::$app->user->isGuest) {
            $alert = new ProductAlert();
            $alert->user_id = Yii::$app->user->getId();
            $alert->product_id = $product_id;
            $alert->created_at = time();
            if ($alert->save) {
                return ['status' => true];
            }
        }
        return [
            'status' => false,
            'message' => 'جهت استفاده از این امکان باید عضویت داشته باشید.',
        ];

    }

    public function actionToggleBookmark($product_id, $active)
    {


        Yii::$app->response->format = Yii::$app->response::FORMAT_JSON;
        if (!Yii::$app->user->isGuest) {
            $userFav = UserFavorite::find()->andWhere(['product_id' => $product_id])->one();

            if (empty($userFav) && $active) {
                $userFav = new UserFavorite();
                $userFav->product_id = $product_id;
                $userFav->user_id = Yii::$app->user->getId();
                $userFav->created_at = time();
                $userFav->save();
                return [
                    'status' => true,
                    'data' => ['added' => 1]
                ];
            } elseif (!empty($userFav) && !$active) {
                $userFav->delete();
                return [
                    'status' => true,
                    'data' => ['added' => -1]
                ];
            }

        }
        return ['status' => false];

    }

    public function actionSubmitComment($product_id)
    {
        $comment = new ProductComments();
        $comment->product_id = $product_id;
        if ($comment->load(Yii::$app->request->post())) {
            if (!Yii::$app->user->isGuest) {
                $comment->user_id = Yii::$app->user->getId();
            }
            $comment->active = 0;
            if ($comment->save()) {
                Yii::$app->session->setFlash('success', 'نظر شما با موفقیت ارسال شد');
            }
        }

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Yii::$app->response::FORMAT_JSON;
            return ['status' => true];
        } else {
            $this->redirect(['product/view', 'id' => $product_id]);
        }
    }

    public function actionSubmitQuestionScore()
    {
        Yii::$app->response->format = Yii::$app->response::FORMAT_JSON;
        if (!Yii::$app->user->isGuest) {
            $question_id = Yii::$app->request->post('id');
            $score = Yii::$app->request->post('score');
            $exist = ProductQuestionsScore::find()
                ->andWhere(['user_id' => Yii::$app->user->id])
                ->andWhere(['question_id' => $question_id])
                ->one();
            if (empty($exist)) {
                $exist = new  ProductQuestionsScore();
                $exist->question_id = $question_id;
                $exist->user_id = Yii::$app->user->id;
            }
            $exist->score = (int)Yii::$app->request->post('score');
            $exist->save();
            return ['status' => true];
        }
        return ['status' => false, 'message' => 'جهت ارسال نظر ابتدا وارد پنل کاربری خود شوید'];
    }

    public function actionSubmitQuestion($product_id)
    {
        Yii::$app->response->format = Yii::$app->response::FORMAT_JSON;

        if (!Yii::$app->user->isGuest) {
            $question = new ProductQuestions();
            $question->product_id = $product_id;
            if ($question->load(Yii::$app->request->post())) {
                if (!Yii::$app->user->isGuest) {
                    $question->user_id = Yii::$app->user->getId();
                }
                $question->active = 0;
                if ($question->save()) {
                    Yii::$app->session->setFlash('success', 'سوال شما با موفقیت ارسال شد');
                }
            }

            if (Yii::$app->request->isAjax) {
                return ['status' => true];
            } else {
                $this->redirect(['product/view', 'id' => $product_id]);
            }
        }
        return ['status' => false, 'message' => 'جهت ارسال نظر ابتدا وارد پنل کاربری خود شوید'];

    }

    public function actionCompaire($p1, $p2)
    {
        $comparison = new ProductComparison();
        $comparison->addProduct(Product::findOne($p1));
        $comparison->addProduct(Product::findOne($p2));
        return $this->render('comparison', compact('comparison'));
    }

    public function actionRequest(){
        $request = new ProductRequested();

        $isMobile = \Yii::$app->request->get('mobile', false);
        if($request->load(Yii::$app->request->post())){
            if(!Yii::$app->user->isGuest){
                $request->user_id = Yii::$app->user->id;
            }
            if($request->save()){
                Yii::$app->session->setFlash('success', 'درخواست شما با موفقیت ثبت شد');
                return $this->redirect(['request', 'mobile' => $isMobile]);
            }

        }
        return $this->render('request', [
            'model' => $request,
            'isMobile' => $isMobile,
        ]);

    }

    public function actionWholesale(){
        $this->layout = 'main-blank';

        if(Yii::$app->request->isPost){
            $request = new Wholesale();
            if (!Yii::$app->user->isGuest){
                $request->user_id = Yii::$app->user->getId();
            }
            $postWS = Yii::$app->request->post('Wholesale');
            $request->name = $postWS['name'];
            $request->phone = $postWS['phone'];
            $request->created_at = time();
            $request->updated_at = time();
            if($request->save()){
                $postWP = Yii::$app->request->post('WholesaleProduct');
                foreach ($postWP['product_id'] as $k => $product_id){
                    if(!empty($product_id)){
                        $newWp = new WholesaleProduct();
                        $newWp->parent_id = $request->id;
                        $newWp->product_id = $product_id;
                        $newWp->quantity = $postWP['quantity'][$k];
                        if(!$newWp->save()){
                            var_dump($newWp->getErrors());die;
                        }
                    }
                }
                Yii::$app->session->setFlash('success', 'درخواست شما با موفقیت ثبت شد');
                return $this->redirect(['wholesale']);

            }
        }



        return $this->render('wholesale', [
            'model' => new WholesaleProduct(),
            'WholeSaleModel' => new Wholesale(),
        ]);
    }

    public function actionWholesaleProduct(){
        $query = Yii::$app->request->get('q');
        $out = [];
        $selected = "";
        $product = Product::find()
            ->select(['id', 'text' => 'name'])
            ->where(['like', 'name', '%'.$query.'%', false])
            ->orderBy('name asc')
            ->limit(20)
            ->asArray()
//            ->createCommand()->getRawSql();var_dump($product);die;$x
            ->all();

        return Json::encode(['results' => $product]);
    }
}