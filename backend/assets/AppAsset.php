<?php

namespace backend\assets;

use yii\web\AssetBundle;

/**
 * Main backend application asset bundle.
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    //public $jsOptions = ['position' => \yii\web\View::POS_HEAD];
    public $css = [
        'css/bootstrap.min.css',
        'css/bootstrap.rtl.min.css',
        'font-awesome/css/font-awesome.css',
        'js/plugins/gritter/jquery.gritter.css',
        'css/animate.css',
        'css/style.rtl.css',
        'css/main.css',

    ];
    public $js = [
//        Mainly scripts

        'js/bootstrap.min.js',
        'js/plugins/metisMenu/jquery.metisMenu.js',
        'js/plugins/slimscroll/jquery.slimscroll.min.js',

        // Handlebars
        'js/handlebars.min-v4.7.7.js',


//        Flot
        'js/plugins/flot/jquery.flot.js',
        'js/plugins/flot/jquery.flot.tooltip.min.js',
        'js/plugins/flot/jquery.flot.spline.js',
        'js/plugins/flot/jquery.flot.resize.js',
        'js/plugins/flot/jquery.flot.pie.js',

//        Peity
        'js/plugins/peity/jquery.peity.min.js',
        'js/demo/peity-demo.js',

//        Custom and plugin javascript
        'js/rada.js',
        'js/plugins/pace/pace.min.js',

//        jQuery UI
        'js/plugins/jquery-ui/jquery-ui.min.js',

//        GITTER
        'js/plugins/gritter/jquery.gritter.min.js',

//        Sparkline
        'js/plugins/sparkline/jquery.sparkline.min.js',

//        Sparkline demo data
        'js/demo/sparkline-demo.js',

//        ChartJS
        'js/plugins/chartJs/Chart.min.js',

//        Toastr
        'js/plugins/toastr/toastr.min.js',

//        'js/select2.full.min.js',

        'js/plugins/sweetalert/sweetalert.min.js',
    ];
    public $depends = [
//        'yii\web\YiiAsset',
//        'yii\bootstrap\BootstrapAsset',
    ];
}
