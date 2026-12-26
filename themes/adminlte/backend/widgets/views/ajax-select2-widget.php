<?php
use yii\web\JsExpression;
use kartik\select2\Select2;
$defaultPluginOptions = [
    'allowClear' => true,
    //'minimumInputLength' => 3,
    'language' => [
        'errorLoading' => new  JsExpression("function () { return 'Waiting for results...'; }"),
    ],
    'ajax' => [
        'url' => $url,
        'dataType' => 'json',
        'data' => new JsExpression('function(params) { return {q:params.term}; }')
    ],
    'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
    'templateResult' => new JsExpression('function(result) { return result.text; }'),
    'templateSelection' => new JsExpression('function (result) { return result.text; }'),
];

$defaultOptions = ['multiple' => false, 'placeholder' => 'جست و جوی ', 'dir' => 'rtl', 'value' => $model->$attribute];
$options = array_merge($defaultOptions , $options);
$pluginOption = array_merge($defaultPluginOptions , isset($pluginOption)?$pluginOption:[]);

echo $form->field($model, $attribute)->widget(Select2::classname(), [
    'data' => $data,
    'options' => $options,
    'pluginOptions' => $pluginOption,
]);

/*
 $form->field($model, $attribute)->widget(Select2::classname(), [
    'data' => ArrayHelper::map(\common\models\User::find()->all(), 'id', 'name'),
    'options' => [
        'placeholder' => 'محصولات مرتبط',
        'dir' => 'rtl',
        'value'=> [$model->$attribute]
    ],
    'pluginOptions' => [
        'ajax' => [
            'url' => $url,
            'dataType' => 'json',
            'data' => new JsExpression('function(params) { return {q:params.term}; }')
        ],
        'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
        'templateResult' => new JsExpression('function(data) { return data.name; }'),
        'templateSelection' => new JsExpression('function (data) { return data.name; }'),
    ],
]);
*/