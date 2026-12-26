<?php

namespace backend\widgets;

use common\components\Widget;
use common\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

class LinkToWidget extends Widget
{
    public $form;
    public $model;
    public $attribute;

    public function run()
    {
        $productURL = Url::to(['property/get-shop-user']);
        return $this->render('linkto', [
            'form' => $this->form,
            'model' => $this->model,
            'attribute' => $this->attribute,
            'url' => $productURL,

        ]);
    }

}