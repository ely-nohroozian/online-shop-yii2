<?php

namespace themes\store\components;

use yii\base\Widget;

class ActiveForm extends \yii\bootstrap4\ActiveForm
{
    public static function begin($config = [])
    {

        $config['options']['class'] = 'is-invalid';
        $config['fieldConfig']['inputOptions']['class']['widget'] = 'input-field';
        $config['fieldConfig']['errorOptions']['class'] = 'invalid-feedback d-block';
//        $config['fieldConfig']['inputOptions']['class']['widget'] = 'input-field';
//        'error' => 'help-inline'
        //$config['errorCssClass'] = 'error-xxx';

        return parent::begin($config);
    }
}
