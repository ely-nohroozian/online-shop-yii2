<?php

use common\models\ticket\TicketMessages;
use yii\bootstrap4\Html;
use \yii\bootstrap4\NavBar;
use \yii\bootstrap4\Nav;
use \kartik\sidenav\SideNav;
use yii\helpers\Url;

$asset = \themes\adminlte\assets\AdminLteLoginAsset::register($this);
$baseImagePath = $asset->baseUrl;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="hold-transition login-page">
<?php $this->beginBody() ?>

<?=$content;?>

<!-- /.login-box -->


<script src="<?=$asset->baseUrl?>/plugins/jquery/jquery.min.js"></script>
<script>
    $(function () {
        $('input').iCheck({
            checkboxClass: 'icheckbox_square-blue',
            radioClass   : 'iradio_square-blue',
            increaseArea : '20%' // optional
        })
    })
</script>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
