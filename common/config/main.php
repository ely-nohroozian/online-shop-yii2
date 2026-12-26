<?php

$config
        = [
    'language' => 'fa',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
        '@root' => dirname(dirname(__DIR__)),
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'components' => [
        'log' => [
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                    'logFile' => '@app/runtime/logs/error.log',
                ],
            ],
        ],
        'cdn' => [
            'class' => '\common\components\CdnComponent',
            'baseUrl' => '',
        ],
        'assetManager' => [
            'bundles' => [
                'yii\web\JqueryAsset' => [
                    'js' => []
                ],
                'yii\bootstrap\BootstrapPluginAsset' => [
                    'js' => []
                ],
                'yii\bootstrap\BootstrapAsset' => [
                    'css' => [],
                ],

            ],
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'dateConverter' => [
            'class' => 'meysampg\intldate\IntlDateClass'
        ],
        'jdate' => [
            'class' => 'jDate\DateTime'
        ],
        'shop' => [
            'class' => 'common\components\shop\Shop'
        ],
        'html2pdf' => [
            'class' => 'yii2tech\html2pdf\Manager',
            'viewPath' => '@app/pdf',
            'converter' => [
                'class' => 'yii2tech\html2pdf\converters\Wkhtmltopdf',
//                'class' => '\yii2tech\html2pdf\converters\Mpdf',
                'defaultOptions' => [
//                    'pageSize' => 'A4',
//                    '--load-error-handling' => "ignore",
//                    '--load-media-error-handling'=> "ignore",
//                    '--enable-local-file-access' => "",
//                    'ignore'
                ]
            ]
        ],
        'i18n' => [
            'class' => 'common\components\I18N',
            'translations' => [
                'app*' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@common/messages',
                    'fileMap' => [
                        'app' => 'app.php',
                        'app/error' => 'error.php',
                    ],
                ],
                'rbacdic*' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@common/messages',
                    'fileMap' => [
                        'app' => 'rbacdic.php',
                        'app/error' => 'error.php',
                    ],
                ],

                'frontend*' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@common/messages',
                ],
                'backend*' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@common/messages',
                ],
            ],
        ],
    ],
    'modules' => [
        'gridview' => [
            'class' => '\kartik\grid\Module'
        ]
    ]
];


//
//$config['modules']['hitCounter'] = [
//    'class' => 'coderius\hitCounter\Module',
//];
//$config['bootstrap'][] = 'coderius\hitCounter\config\Bootstrap';

return $config;