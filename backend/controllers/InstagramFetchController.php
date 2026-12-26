<?php

namespace backend\controllers;

use common\components\FileManager;
use common\components\instagram\Scraper;
use common\components\instagram\Utility;
use common\models\CategoryProperty;
use common\models\general\Collection;
use common\models\instagram\import\Schedule;
use common\models\Main;
use common\models\property\ProductPropertyAssign;
use common\models\property\PropertyAddedPrice;
use common\models\property\PropertyColorValue;
use common\models\property\PropertyName;
use common\models\property\PropertySelectiveValue;
use common\models\property\PropertyTextValue;
use igogo5yo\uploadfromurl\UploadFromUrl;
use Yii;
use common\models\product\Product;
use common\models\product\ProductSearch;
use yii\data\ArrayDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

/**
 * ProductController implements the CRUD actions for Product model.
 */
class InstagramFetchController extends MainController
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
//                    'delete-image' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all Product models.
     * @return mixed
     */
    public function actionIndex($account = null)
    {

        $models = [];


        if (Yii::$app->request->isPost) {
            die;
            $post = Yii::$app->request->post('post');
            if (count($post)) {
                foreach ($post as $p => $tmp) {
                    $sch = new Schedule();
                    $sch->shop_id = Yii::$app->shop->getId();
                    $sch->media_id = $p;
                    $sch->status = Schedule::STATUS_ACTIVATE;
                    $sch->save();
                }

                Yii::$app->session->setFlash('success', "اطلاعات به زودی به سیستم شما اضافه می شود");
                return $this->redirect(['import', 'account' => $account]);

            }
        }

        if ($account != null) {
            $instagram = new Scraper($account);
            if ($instagram->isExist()) {
                $models = $instagram->getImageMedia(100);
            } else {
                echo "not exist";
                die;
            }
        }
        var_dump(count($models));

        $dataProvider = new ArrayDataProvider([
            'allModels' => $models,
        ]);


        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'account' => $account
        ]);

    }

    /**
     * Displays a single Product model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $cache = \Yii::$app->cache;
        $cacheKey = 'insta_image_by_id_' . $id . "_" . rand(0, 100000);
        $content = $cache->get($cacheKey);


        if (empty($content)) {
            $instagram = new Scraper();
            $media = $instagram->getMediaById($id);
            $content = file_get_contents($media['images'][0]['l']);
            $cache->set($cacheKey, $content);
        }

        $response = \Yii::$app->response;
        $response->format = yii\web\Response::FORMAT_RAW;
        $response->headers->add('content-type', 'image/jpeg');
        $response->data = $content;
        return $response;


    }

    /**
     * Creates a new Product model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionConfirm($id)
    {
        $instagram = new Scraper(null);
        $media = $instagram->getMediaById($id);
        $model = new Product();

        return $this->render('index', [
            'model' => $model,
            'media' => $media
        ]);
        return $this->redirect(['product/create', 'type' => 'instagram', 'media_id' => $id]);
    }


    /**
     * Finds the Product model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Product the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        $model = Product::find()
            ->andWhere(['shop_id' => Yii::$app->shop->getId()])
            ->andWhere(['id' => $id])
            ->one();
        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionImport($account)
    {
        $scheduls = Schedule::find()->andWhere(['status' => Schedule::STATUS_ACTIVATE])->all();
        $insta = new Scraper();

        foreach ($scheduls as $sch) {

            $media_id = $sch->media_id;
            var_dump($media_id);
            $media = $insta->getMediaById($media_id);

            if ($media != false) {
                $name = preg_split('#\r?\n#', $media['caption'], 0)[0];
                $name = Utility::removeEmoji($name);


                /**
                 * @todo Use transaction
                 */
                // Create Collection
                $collection = new Collection();
                $collection->name = $name;
                $collection->created_at = time();
                $collection->save();

                // Create Product
                $product = new Product();
                $product->scenario = Product::SCENARIO_INSTAGRAM_IMPORT;
                $product->collection_id = $collection->id;
                $product->status = Product::STATUS_INACTIVE;
                $product->name = $name;
                $product->description = $media['caption'];
                $product->shop_id = $sch->shop_id;

                foreach ($media['images'] as $img) {
                    $images = [UploadFromUrl::initWithUrl($img['h'])];
                    $files = FileManager::uploadMultipleFile( $images, $collection->id);
                    if (empty($product->image_id)) {
                        $product->image_id = (!empty($files) ? $files[0] : null);
                        $product->save();
                    }
                }
                if ($product->save()) {
                    $sch->status = 0;
                    $sch->save();
                }
            }

        }
        return $this->redirect(['index', 'account' => $account]);

    }

}
