<?php
try {
    defined('YII_DEBUG') or define('YII_DEBUG', true);
    defined('YII_ENV') or define('YII_ENV', 'dev');

    require __DIR__ . '/../../../vendor/autoload.php';
    require __DIR__ . '/../../../vendor/yiisoft/yii2/Yii.php';
    require __DIR__ . '/../../../common/config/bootstrap.php';
    require __DIR__ . '/../../v1/config/bootstrap.php';

    $config = yii\helpers\ArrayHelper::merge(
        require __DIR__ . '/../../../common/config/main.php',
        require __DIR__ . '/../../../common/config/main-local.php',
        require __DIR__ . '/../../v1/config/main.php',
        require __DIR__ . '/../../v1/config/main-local.php'
    );

    (new yii\web\Application($config))->run();
} catch (Exception $exception) {
    $filePath = realpath(__DIR__ . '/../logs')."/".date('Y-m-d H:i:s').".log";
    $logMessage = date('Y-m-d H:i:s') . ' - ' . $exception->getMessage() . "\n";
    file_put_contents($filePath, $logMessage, FILE_APPEND | LOCK_EX);

}