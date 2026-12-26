<?php

use yii\helpers\Html;
use themes\adminlte\template\Html as TemplateHTML;

/* @var $this yii\web\View */
/* @var $model common\models\user\UserWallet */

$this->title = Yii::t('app', 'Update User Wallet: {name}', [
    'name' => $model->id,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'User Wallets'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>

<?= TemplateHTML::Card( $this->render('_form', [
    'model' => $model,
])) ?>

