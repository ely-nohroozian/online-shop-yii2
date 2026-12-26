<?php

use yii\helpers\Html;
use themes\adminlte\template\Html as TemplateHTML;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\buy\Factor */

$this->title = Yii::t('app', 'Update Factor: {name}', [
    'name' => $model->id,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Factors'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>

<?php $form = ActiveForm::begin(); ?>

<div class="row">
    <div class="col-12">
        <?php

        if(($model->delivery) && ($model->delivery->address)){
            $address = $model->delivery->address;
            echo TemplateHTML::Card("<b>$address->title</b> : $address->address ", "آدرس دریافتی");
        }
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-8">
        <?= TemplateHTML::Card( $this->render('_form', [
            'model' => $model,
            'form' => $form,
        ]), 'اطلاعات کلی') ?>
    </div>
    <div class="col-md-4">
        <?= TemplateHTML::Card( $this->render('_actions', [
            'model' => $model,
            'form' => $form,
        ]), 'ابزار ها') ?>

    </div>
</div>

<div class="row">
    <div class="container">
        <?php

        echo TemplateHTML::Card($this->render('_form/products', compact('model', 'form')));

        ?>
    </div>
</div>



<?php ActiveForm::end(); ?>


