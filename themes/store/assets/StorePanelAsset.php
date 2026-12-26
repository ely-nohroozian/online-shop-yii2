<?php

namespace themes\store\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class StorePanelAsset extends AssetBundle
{
    public $sourcePath = '@themes/store/frontend/web';
   // public $baseUrl = '@web/';
    public $css = [

        'assets/css/bootstrap.rtl.css',
        'assets/css/all.min.css',
        'assets/css/panel.css',
        'assets/css/panel-patch.css',
    ];
    public $js = [
//        'js/core/jquery.3.2.1.min.js',
//        'assets/js/jquery-3.6.0.min.js',
        'assets/js/bootstrap.min.js',
    ];
    public $depends = [
//        'yii\web\YiiAsset',
//        'yii\bootstrap\BootstrapAsset',
    ];
}
