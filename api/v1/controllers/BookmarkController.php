<?php

namespace api\v1\controllers;

use common\components\JwtComponent;
use common\components\ReturnStatus;
use common\components\Score;
use common\components\shop\Credit;
use common\components\shop\ProductComponent;
use common\models\product\ProductBookmark;
use Yii;
use yii\data\ActiveDataProvider;


class BookmarkController extends MainController
{
    protected $loginedActions = ['submit', 'list'];

    public function actionSubmit()
    {


        if (empty($this->bodyParams['product_id'])) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES, ['product_id']);
        }

        if (!$this->validateProductId($this->bodyParams['product_id'])) {
            return ReturnStatus::failed(ReturnStatus::INVALID_DATA);
        }

        $isExist = ProductBookmark::findOne([
            'product_id' => $this->bodyParams['product_id'] ,
            'user_id' => \Yii::$app->user->getId()
        ]);

        if(empty($isExist)){
            $model = new ProductBookmark();
            $model->product_id = $this->bodyParams['product_id'];
            $model->user_id = \Yii::$app->user->getId() ;
            if ($model->save()) {
                Score::submit(Score::SCORE_BOOKMARK);
                return ReturnStatus::success();
            }
        }else{
            $isExist->delete();
        }
        return ReturnStatus::success();

    }

    public function actionList()
    {
        $page = Yii::$app->request->get('page');
        $perPage = Yii::$app->request->get('perPage');

        $items = new ActiveDataProvider([
            'query' => ProductBookmark::find()
                ->where(['user_id' => \Yii::$app->user->getId()])
                ->limit($perPage)
                ->offset($page * $perPage),
            'pagination' => [
                'page' => $page,
                'pageSize' => !$perPage ? '6' : $perPage],
        ]);

        if ($items->totalCount > 0) {
            $data = [];
            foreach ($items->getModels() as $model) {
                $prodct = new ProductComponent($model->product);
                $data[] = $prodct->getSummary();
            }
            return ReturnStatus::success($data);
        } else {
            return ReturnStatus::success([]);

        }


    }

}
