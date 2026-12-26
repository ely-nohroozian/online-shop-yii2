<?php

namespace themes\store\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class StoreAsset extends AssetBundle
{
    public $sourcePath = '@themes/store/frontend/web';
   // public $baseUrl = '@web/';
    public $css = [

        'assets/css/bootstrap.rtl.css',
        'assets/css/all.min.css',
        'assets/css/style.css',
        'assets/css/style-patch.css',
        'assets/css/responsive.css',
        'assets/css/owl.carousel.css',
        'assets/css/owl.theme.css',
        'assets/css/owl.theme.default.css',
        'assets/js/select2/css/select2.css',
        'assets/js/select2-bootstrap4-theme/select2-bootstrap4.min.css',

    ];
    public $js = [
//        'js/core/jquery.3.2.1.min.js',
//        'assets/js/jquery-3.6.0.min.js',
        'assets/js/owl.carousel.min.js',
        'assets/js/bootstrap.min.js',
        'assets/js/sweetalert/sweetalert.min.js',
        'assets/js/public.js',
        'assets/js/select2/js/select2.js',
    ];
    public $depends = [
//        'yii\web\YiiAsset',
//        'yii\bootstrap\BootstrapAsset',
    ];
}
