<?php


namespace common\components;


use yii\web\UrlManager;

class CdnComponent
{

    private $_moduleConfig = [
        'backend' => '/config/main.php',
        'frontend' => '/config/main.php',
        'api' => 'v1/config/main.php',
    ];


    private $_urlManager =[];

    public $baseUrl;

    public function getUrl($relativePath)
    {

        return $this->baseUrl . $relativePath;
    }

    private function __getModuleConfig($module)
    {
        $rootPath = realpath(__DIR__ . '/../../'.$module.'/');

        return include $rootPath .  DIRECTORY_SEPARATOR . $this->_moduleConfig[$module];
    }

    private function toModule($moduleName, $route){
        if(!isset($this->_urlManager[$moduleName])){
            $urlManager = new UrlManager();
            $config = self::__getModuleConfig($moduleName);
            if (isset($config['components']['urlManager'])) {
                $urlManager->rules = $config['components']['urlManager']['rules'];
                $urlManager->enablePrettyUrl = $config['components']['urlManager']['enablePrettyUrl'];
                $urlManager->showScriptName = $config['components']['urlManager']['showScriptName'];
            }
            $this->_urlManager[$moduleName] = $urlManager;
        }
        return $this->baseUrl . ltrim($this->_urlManager[$moduleName]->createUrl($route), "/");

    }

    /**
     *  NOT WORK
     * @param $route
     * @return string
     */
//    public function toApi($route){
//        return $this->toModule('api', $route);
//    }

    public function toFrontend($route)
    {
        return $this->toModule('frontend', $route);
    }

}