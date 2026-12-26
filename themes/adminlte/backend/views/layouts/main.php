<?php

use common\models\buy\Delivery;
use common\models\ticket\TicketMessages;
use yii\bootstrap4\Html;
use \yii\bootstrap4\NavBar;
use \yii\bootstrap4\Nav;
use \kartik\sidenav\SideNav;
use yii\helpers\Url;

$asset = \themes\adminlte\assets\AdminLteAsset::register($this);
$baseImagePath = $asset->baseUrl;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <link rel="apple-touch-icon" sizes="76x76" href="<?= $baseImagePath ?>/apple-icon.png">
    <link rel="icon" type="image/png" href="<?= $baseImagePath ?>/favicon.png">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no'
          name='viewport'/>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<?php $this->beginBody() ?>

<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
            </li>
<!--            <li class="nav-item d-none d-sm-inline-block">-->
<!--                <a href="index3.html" class="nav-link">Home</a>-->
<!--            </li>-->
<!--            <li class="nav-item d-none d-sm-inline-block">-->
<!--                <a href="#" class="nav-link">Contact</a>-->
<!--            </li>-->
        </ul>

        <!-- SEARCH FORM -->
        <form class="form-inline ml-3">
<!--            <div class="input-group input-group-sm">-->
<!--                <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">-->
<!--                <div class="input-group-append">-->
<!--                    <button class="btn btn-navbar" type="submit">-->
<!--                        <i class="fas fa-search"></i>-->
<!--                    </button>-->
<!--                </div>-->
<!--            </div>-->
        </form>

        <!-- Right navbar links -->
        <ul class="navbar-nav mr-auto-navbav">
            <!-- Messages Dropdown Menu -->
            <li class="nav-item dropdown">
                <a class="nav-link" href="<?=Url::to(['ticket/index'])?>">
                    <i class="far fa-comments"></i>
                    <?php
                    $ticketCount =
                        TicketMessages::find()
                            ->andWhere(['is_seen' => 0])
                            ->count();
                    ?>
                    <?=($ticketCount>0)?'<span class="badge badge-danger navbar-badge">'.$ticketCount.'</span>':''?>
                </a>

            </li>
            <!-- Notifications Dropdown Menu -->
            <li class="nav-item dropdown">
                <?php
                $newDelivery = Delivery::find()->isNew()->count();
                ?>


                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-bell"></i>
                    <span class="badge badge-warning navbar-badge"><?=$newDelivery?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <?php
                    if($newDelivery>0){
                        ?>
                        <div class="dropdown-divider"></div>
                        <a href="<?=Url::to(['delivery/index'])?>" class="dropdown-item">
                            <i class="fas fa-box mr-2"></i> <?=$newDelivery?> درخواست ارسال
                        </a>
                    <?php

                    }
                    ?>

                </div>
            </li>
            <li class="nav-item ">
                <a class="nav-link" name="خروج" href="<?=Url::to(['site/logout'])?>">
                    <i class="fas fa-sign-out-alt"></i>
                </a>

            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="" class="brand-link">
            <img src="<?= $baseImagePath ?>/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
                 style="opacity: .8">
            <span class="brand-text font-weight-light">پنل مدیریت</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Sidebar user panel (optional) -->
            <?php
            if(!Yii::$app->user->isGuest){
            ?>
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="<?=Yii::$app->user->getIdentity()->avatarImage;?>" class="img-circle elevation-2" alt="User Image">
                </div>
                <div class="info">
                    <a href="#" class="d-block">
                        <?php
                        $fullname = Yii::$app->user->getIdentity()->name." ".Yii::$app->user->getIdentity()->family;
                        echo (trim($fullname) != "")?$fullname:" -- ";
                        ?>
                    </a>
                </div>
            </div>
            <?php
            }
            ?>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <?php
                echo $this->render('menu');
                ?>
            </nav>
            <!-- /.sidebar-menu -->
        </div>
        <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <?php
                /*
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark"><?=$this->title?></h1>
                    </div><!-- /.col -->

                    <div class="col-sm-6">
                        <?php
                        if(isset($this->params['breadcrumbs'])){
                           echo \themes\adminlte\template\Html::BreadCrumb($this->params['breadcrumbs']);
                        }
                        ?>
                    </div><!-- /.col -->
                </div><!-- /.row -->
                */ ?>
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <?php if (Yii::$app->session->hasFlash('error')): ?>

            <?php
            $errorContent = Yii::$app->session->getFlash('error');
            if(strpos($errorContent, '<li>')){
            ?>
            <div class="container-fluid mt-3">
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <strong> خطا !</strong>
                    <?php echo ($errorContent);?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
            </div>
            <?php } ?>

        <?php endif; ?>

        <?php if (Yii::$app->session->hasFlash('success')): ?>
            <div class="container-fluid mt-3">
                <div class="alert alert-success alert-dismissible " role="alert">
                    <strong></strong>
                    <?php echo (Yii::$app->session->getFlash('success'));?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
            </div>

        <?php endif; ?>

        <!-- Main content -->
        <section class="content">
            <?= $content ?>
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <footer class="main-footer">
        <div class="float-right d-none d-sm-inline-block">
            <b>نسخه</b> 2.0
        </div>
    </footer>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
<script src="<?=$asset->baseUrl?>/plugins/jquery/jquery.min.js"></script>
<?php $this->endBody() ?>
<script>
    $.widget.bridge('uibutton', $.ui.button)
</script>
</body>
</html>
<?php $this->endPage() ?>
