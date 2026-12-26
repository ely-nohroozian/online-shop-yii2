<?php

namespace themes\adminlte\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class AdminLteLoginAsset extends AssetBundle
{
    public $sourcePath = '@root/themes/adminlte/backend/web';
    // public $baseUrl = '@web/';
    public $css = [
        "plugins/font-awesome/css/font-awesome.min.css",
        "https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css",
        "dist/css/adminlte.min.css",
        "plugins/iCheck/flat/blue.css",
//        "dist/css/bootstrap-rtl.min.css",
        "dist/css/custom-style.css",

    ];
    public $js = [
        'plugins/bootstrap/js/bootstrap.bundle.min.js',
        'plugins/iCheck/icheck.min.js',




    ];
    public $depends = [
//        'yii\web\YiiAsset',
//        'yii\bootstrap\BootstrapAsset',
    ];
}
