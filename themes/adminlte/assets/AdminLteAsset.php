<?php

namespace themes\adminlte\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class AdminLteAsset extends AssetBundle
{
    public $sourcePath = '@root/themes/adminlte/backend/web';
    // public $baseUrl = '@web/';
    public $css = [
        "dist/css/mystyle.css",
        "dist/css/fontiran.css",
        "plugins/fontawesome-free/css/all.min.css",
        "https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css",
        "plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css",
        "plugins/icheck-bootstrap/icheck-bootstrap.min.css",
        "plugins/jqvmap/jqvmap.min.css",
        "dist/css/adminlte.min.css",
        "plugins/overlayScrollbars/css/OverlayScrollbars.min.css",
        "plugins/daterangepicker/daterangepicker.css",
        "plugins/summernote/summernote-bs4.css",
        "https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700",
//        "https://cdn.rtlcss.com/bootstrap/v4.2.1/css/bootstrap.min.css",
        "dist/css/bootstrap4.2.1.css",
//        "dist/css/bootstrap-rtl.min.css",
        "dist/css/custom.css",
        "dist/css/candlestick.css",
        "plugins/fontawesome-free/css/all.min.css",
        "plugins/font-awesome/css/font-awesome.min.css",
        "https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css",
        "dist/css/adminlte.min.css",
        "plugins/iCheck/flat/blue.css",
        "plugins/morris/morris.css",
        "plugins/jvectormap/jquery-jvectormap-1.2.2.css",
        "plugins/datepicker/datepicker3.css",
        "plugins/daterangepicker/daterangepicker-bs3.css",
        "plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css",
        "https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700",
//        "dist/css/bootstrap-rtl.min.css",
        "dist/css/custom-style.css",
        'dist/css/bootstrap-toggle.min.css',
        "plugins/bootstrap-dialog/css/bootstrap-dialog.min.css",
//        "dist/persianDate/persian-datepicker.css",
        "plugins/md.bootstrap-persian-date-time-picker-master-bs4/dist/jquery.md.bootstrap.datetimepicker.style.css",

    ];
    public $js = [
//        'plugins/jquery/jquery.min.js', use in layout
        'plugins/jquery-ui/jquery-ui.min.js',
        'https://cdn.rtlcss.com/bootstrap/v4.5.3/js/bootstrap.min.js',
        'plugins/bootstrap/js/bootstrap.bundle.min.js',
//        'plugins/chart.js/Chart.min.js',
        'dist/js/hammer.min.js',
        'dist/js/jquery.hammer.js',
        //"plugins/sparklines/sparkline.js", //chart
//        "plugins/jqvmap/jquery.vmap.min.js",
//        "plugins/jqvmap/maps/jquery.vmap.world.js",
        "plugins/jquery-knob/jquery.knob.min.js",
        "plugins/moment/moment.min.js",
        "plugins/daterangepicker/daterangepicker.js",
        "plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js",
        "plugins/summernote/summernote-bs4.min.js",
        "plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js",
        "dist/js/adminlte.js",
        "dist/js/candlestick.js",
        'dist/js/bootstrap-toggle.min.js',
        "plugins/bootstrap-dialog/js/bootstrap-dialog.min.js",
//        "dist/persianDate/persian-date.js",
//        "dist/persianDate/persian-datepicker.js"
        "plugins/md.bootstrap-persian-date-time-picker-master-bs4/dist/jquery.md.bootstrap.datetimepicker.js",
//        "dist/js/pages/dashboard.js",
        //"dist/js/demo.js",


    ];
    public $depends = [
//        'yii\web\YiiAsset',
//        'yii\bootstrap\BootstrapAsset',
    ];
}
