<?php

/* @var $this \yii\web\View */

/* @var $content string */

use common\models\LoginForm;
use frontend\models\SignupForm;
use yii\helpers\Html;
use \themes\store\assets\StoreAsset;

$asset = StoreAsset::register($this);
$baseImagePath = $asset->baseUrl.'/assets/img';

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <base href="<?=$asset->baseUrl.'/'?>">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>
<div class="Login">
    <div class="CircleBG"></div>
    <div class="loginReg">
        <img src="assets/img/logo-2.png" />
        <div class="form">
            <?=$content;?>
        </div>
    </div>
</div>
<script src="<?=$asset->baseUrl?>/assets/js/jquery-3.6.0.min.js"></script>

<?php $this->endBody() ?>
</body>
</html>
<?= \coderius\hitCounter\widgets\hitCounter\HitCounterWidget::widget([]); ?>

<?php $this->endPage() ?>
