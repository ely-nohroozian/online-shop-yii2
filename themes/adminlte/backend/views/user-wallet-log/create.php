<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\user\UserWalletLog */

$this->title = Yii::t('app', 'Create User Wallet Log');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'User Wallet Logs'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-wallet-log-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
