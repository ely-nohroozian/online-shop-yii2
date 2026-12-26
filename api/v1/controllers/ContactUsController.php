<?php

namespace api\v1\controllers;

use common\components\JwtComponent;
use common\components\ReturnStatus;
use common\models\general\ContactUs;


class ContactUsController extends MainController
{

    protected $loginedActions = ['submit'];

    public function actionSubmit()
    {

        if (empty($this->bodyParams['title']) || empty($this->bodyParams['body']) || empty($this->bodyParams['mobile'])) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES, ['title' , 'body' , 'mobile']);
        }

        $model = new ContactUs();
        $model->user_id = (\Yii::$app->user->getIsGuest() ? \Yii::$app->user->getId() : null);
        $model->body = $this->bodyParams['body'];
        $model->title = $this->bodyParams['title'];
        $model->mobile = $this->bodyParams['mobile'];
        $model->email = (!empty( $this->bodyParams['email']) ?  $this->bodyParams['email'] : null);
        $model->created_at = time();
        if ($model->save()) {
            return ReturnStatus::success();
        }
    }


}
