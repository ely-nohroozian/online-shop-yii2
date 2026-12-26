<?php

namespace api\v1\controllers;

use common\components\JwtComponent;
use common\components\ReturnStatus;
use common\components\Score;
use common\models\buy\Cart;
use common\models\buy\Factor;
use common\models\product\ProductComments;
use Yii;
use yii\data\ActiveDataProvider;

class CommentController extends MainController
{

    public function actionSubmit()
    {
        if (empty($this->bodyParams['product_id']) || empty($this->bodyParams['comment'])) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES, ['product_id', 'comment']);
        }

        if (!$this->validateProductId($this->bodyParams['product_id'])) {
            return ReturnStatus::failed(ReturnStatus::INVALID_DATA);
        }

        $comment = new ProductComments();
        $comment->product_id = $this->bodyParams['product_id'];
        $comment->comment = $this->bodyParams['comment'];
        $comment->user_id = Yii::$app->user->getIsGuest() ? null : Yii::$app->user->getIdentity()->getId();
        $comment->created_at = time();
        $comment->active = ProductComments::STATUS_INACTIVE;
        $comment->reply_id = isset($this->bodyParams['reply_id']) ? $this->bodyParams['reply_id'] : null;
        if ($comment->save()) {
            if (!Yii::$app->user->getIsGuest()) {
                Score::submit(Score::SCORE_COMMENT);
            }

            return ReturnStatus::success();
        }
    }

    public function actionList()
    {
        $page = Yii::$app->request->get('page', 1);
        $page--;
        $perPage = Yii::$app->request->get('perPage');
        $id = Yii::$app->request->get('id');

        if (empty($id)) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES);
        }

        $items = new ActiveDataProvider([
            'query' => ProductComments::find()
                ->where(['product_id' => $id])
                ->andWhere(['active' => ProductComments::STATUS_ACTIVATE])
                ->andWhere(['reply_id' => NULL])
                ->limit($perPage)
                ->offset($page * $perPage),
            'pagination' => [
                'page' => $page,
                'pageSize' => !$perPage ? '6' : $perPage],
        ]);

        $result = [];
        if ($items->totalCount != 0) {
            foreach ($items->getModels() as $comment) {

                $replies = $comment->productComments;
                $replyData = [];
                if (!empty($replies)) {

                    foreach ($replies as $reply) {

                        $user = $reply->user;
                        $replyData[] = [
                            'body' => "" . $reply->comment,
                            'name' => $user ? $reply->user->name : "",
                            'avatar' => $user ? $reply->user->getAvatarImage() : '',
                        ];
                    }

                }

                $isBuyer = Cart::find()
                    ->innerJoinWith('factor')
                    ->andWhere(['product_id' => $comment->product_id])
                    ->andWhere(['user_id' => $comment->user_id])
                    ->andWhere([Factor::tableName() . '.status' => Factor::STATUS_CANCELLED])
                    ->one();

                $user = $comment->user;
                $result[] = [
                    'comment' => $comment->comment,
                    'name' => empty($user) ? "" : $user->name,
                    'avatar' => empty($user) ? "" : $user->getAvatarImage(),
                    'date' => \Yii::$app->jdate->date("Y/m/d", $comment->created_at),
                    'is_buyer' => empty($isBuyer) ? "0" : "1",
                    'reply' => $replyData,
                ];
            }
        }

        if ($items->totalCount > 0) {
            return ReturnStatus::success($result);
        } else {
            return ReturnStatus::success([]);
        }


    }

}
