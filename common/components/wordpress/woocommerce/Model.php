<?php


namespace common\components\wordpress\woocommerce;

use common\components\wordpress\Woocommerce;
use common\models\Main;
use yii\gii\generators\model\Generator;

class Model  extends Main
{

    public function __construct($config = [])
    {
        parent::__construct($config);
    }

    public static  function generator($endPoint){

        $endPoint = ucfirst($endPoint);

        $className = '\common\models\wordpress\woocommerce\\'.($endPoint);

        $metaFileDirectory = \Yii::getAlias('@temp/wordpress/model/woocommerce/');

        if(!is_dir($metaFileDirectory)){
            mkdir($metaFileDirectory, 0777, true);
        }

//        $r = new \ReflectionClass($endPont);
//        $endPoint = $r->getShortName();

        $metaFile = $metaFileDirectory."".$endPoint.".meta";

        if(!class_exists($className,  true)){
            $sample = file_get_contents(__DIR__."/model/_sample._inc");
            $result = null;
            $wc = new Woocommerce();

            $actionName = "list".($endPoint);
            eval("\$result = \$wc->{$actionName}();");

            if(!empty($result)){
                $data = (array) current($result);
                $key = array_keys($data);

                $rule = "[['".implode("','" , $key)."'], 'safe']";
                $variables = "public \$".implode(";\n public $" , $key).";";
                $sample = str_replace(['"{%rules%}"', '"{%endPoint%}"', '"{%variables%}"'], [$rule, $endPoint, $variables] , $sample);
                $modelFile = \Yii::getAlias('@common/models/wordpress/woocommerce/'.($endPoint).".php");
                if(!is_dir(dirname($modelFile))){
                    mkdir(dirname($modelFile), 0777, true);
                }
                file_put_contents($modelFile, $sample);

                $modelFileSearch = \Yii::getAlias('@common/models/wordpress/woocommerce/'.($endPoint)."Search.php");
                $sampleSearch = file_get_contents(__DIR__."/model/_sampleSearch._inc");
                $sampleSearch = str_replace(['"{%rules%}"', '"{%endPoint%}"'], [$rule, $endPoint] , $sampleSearch);
                file_put_contents($modelFileSearch, $sampleSearch);


            }else{
                throw new \Exception(' No data for create meta model');
            }

        }



    }
}