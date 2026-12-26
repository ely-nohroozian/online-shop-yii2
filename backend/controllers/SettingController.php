<?php

namespace backend\controllers;

use common\components\FileManager;
use common\models\CategoryProperty;
use common\models\CategoryPropertySearch;
use common\models\general\Collection;
use common\models\property\PropertyNameSearch;
use common\models\Settings;
use Yii;
use common\models\Category;
use common\models\CategorySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

/**
 * CategoryController implements the CRUD actions for Category model.
 */
class SettingController extends MainController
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
                ],
            ],
        ];
    }

    /**
     * Lists all Category models.
     * @return mixed
     */
    public function actionIndex()
    {


        return $this->render('index', [
        ]);
    }
}
