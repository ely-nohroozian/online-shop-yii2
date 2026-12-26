<?php

namespace backend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class DefaultAsset extends AssetBundle
{
    public $sourcePath = '@frontend/themes/default/web';
   // public $baseUrl = '@web/';
    public $css = [
        'fonts/font-awesome/css/font-awesome.min.css',
        'css/bootstrap.min.css',
        'css/now-ui-kit.css',
        'css/plugins/owl.carousel.css',
        'css/plugins/owl.theme.default.min.css',
        'css/plugins/bootstrap-dialog.min.css',
        'css/main.css',
        'css/patch.css',

    ];
    public $js = [
//        'js/core/jquery.3.2.1.min.js',
        'js/core/popper.min.js',
        'js/core/bootstrap.min.js',
        'js/plugins/bootstrap-switch.js',
        'js/plugins/nouislider.min.js',
        'js/plugins/bootstrap-datepicker.js',
        'js/plugins/jquery.sharrre.js',
        'js/now-ui-kit.js',
        'js/plugins/countdown.min.js',
        'js/plugins/owl.carousel.min.js',
        'js/plugins/jquery.easing.1.3.min.js',
        'js/main.js',
        'js/sweetalert/sweetalert.min.js',
        'js/plugins/bootstrap-dialog.min.js'

    ];
    public $depends = [
//        'yii\web\YiiAsset',
//        'yii\bootstrap\BootstrapAsset',
    ];
}
