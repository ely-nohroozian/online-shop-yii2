<?php

namespace api\v1\controllers;

use common\components\JwtComponent;
use common\components\ReturnStatus;
use common\components\Score;
use common\models\product\ProductComments;
use common\models\product\ProductQuestions;
use common\models\product\ProductQuestionsScore;
use Yii;
use yii\data\ActiveDataProvider;

class QuestionController extends MainController
{

    public function actionSubmitScore()
    {
        if (empty($this->bodyParams['score']) || empty($this->bodyParams['question_id'])) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES, ['score', 'question_id']);
        }



        $quesctionScore = new ProductQuestionsScore();
        $quesctionScore->question_id = $this->bodyParams['question_id'];
        $quesctionScore->user_id = Yii::$app->user->getIsGuest() ? null : Yii::$app->user->getIdentity()->getId();;
        $quesctionScore->score = $this->bodyParams['score'];
        if ($quesctionScore->save()) {
            return ReturnStatus::success();
        }
        return ReturnStatus::failed(ReturnStatus::ERROR_NOT_SAVED, $quesctionScore->getErrors());
    }

    public function actionSubmit()
    {
        if (empty($this->bodyParams['product_id']) || empty($this->bodyParams['question'])) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES, ['product_id', 'question']);
        }

        if (!$this->validateProductId($this->bodyParams['product_id'])) {
            return ReturnStatus::failed(ReturnStatus::INVALID_DATA);
        }

        $comment = new ProductQuestions();
        $comment->product_id = $this->bodyParams['product_id'];
        $comment->body = $this->bodyParams['question'];
        $comment->user_id = Yii::$app->user->getIsGuest() ? null : Yii::$app->user->getIdentity()->getId();
        $comment->created_at = time();
        $comment->active = ProductComments::STATUS_INACTIVE;
        $comment->reply_to = isset($this->bodyParams['reply_to']) ? $this->bodyParams['reply_to'] : null;
        if ($comment->save()) {
            if (!Yii::$app->user->getIsGuest()) {
                Score::submit(Score::SCORE_QUESTION);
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
            'query' => ProductQuestions::find()
//                ->select([ProductQuestions::tableName().'.id', ''])
                ->where(['product_id' => $id])
                ->andWhere(['active' => ProductComments::STATUS_ACTIVATE])
//                ->leftJoin(ProductQuestions::tableName()." ansTable", 'ansTable.reply_to = '.ProductQuestions::tableName().'.id')
                ->andWhere(['reply_to' => NULL])
                ->limit($perPage)
                ->offset($page * $perPage),
            'pagination' => [
                'page' => $page,
                'pageSize' => !$perPage ? '6' : $perPage],
        ]);

        $result = [];


        if ($items->totalCount != 0) {
            foreach ($items->getModels() as $question) {
                $replies = $question->answers;
                $replyData = [];
                if (!empty($replies)) {

                    foreach ($replies as $reply) {

                        $scores = $reply->getProductQuestionsScores()
                            ->select([new \yii\db\Expression('SUM(score) as sum_score'), 'score'])
                            ->groupBy('score')
                            ->indexBy('score')
                            ->asArray()
                            ->all();

                        $isUseful = (int)(isset($scores[1]) ? $scores[1]['sum_score'] : 0);
                        $unUseful = (int)(isset($scores[-1]) ? ($scores[-1]['sum_score'] * (-1)) : 0);

                        $user = $reply->user;
                        $replyData[] = [
                            'body' => "" . $reply->body,
                            'name' => $user ? $reply->user->name : "",
                            'avatar' => $user ? $reply->user->getAvatarImage() : '',
                            'isUseful' => $isUseful,
                            'unUseful' => $unUseful,
                        ];
                    }

                }

                $user = $question->user;
                $result[] = [
                    'body' => "" . $question->body,
                    'name' => empty($user) ? "" : $user->name,
                    'avatar' => empty($user) ? "" : $user->getAvatarImage(),
                    'date' => \Yii::$app->jdate->date("Y/m/d", $question->created_at),
                    'reply' => $replyData,
                ];
            }
        }
        if ($items->totalCount > 0) {
            return ReturnStatus::success($result);
        } else {
            return ReturnStatus::failed(ReturnStatus::NOT_FOUND);
        }


    }

}
