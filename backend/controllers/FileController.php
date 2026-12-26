<?php
namespace backend\controllers;

use common\components\FileManager;
use common\models\LoginFormAdmin;
use common\models\product\Product;
use common\models\Shop;
use common\models\SignupForm;
use common\models\Sms;
use common\models\User;
use Yii;
use yii\bootstrap\ActiveForm;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\LoginForm;
use yii\web\Response;

/**
 * Site controller
 */
class FileController extends MainController
{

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
        return $this->render('index');
    }

    public function actionImage($section,int  $collectionId,int  $fileId)
    {
        $path = FileManager::getBasePath() .   DIRECTORY_SEPARATOR . ((int) $collectionId ) . DIRECTORY_SEPARATOR . ((int) $fileId).".";
        $files = glob($path."*");
        if(!empty($files)){
            $response = \Yii::$app->response;
            $response->format = yii\web\Response::FORMAT_RAW;
            $response->headers->add('content-type', 'image/jpg');
            $response->data = file_get_contents(current($files));;
            return $response;
        }
    }

}
