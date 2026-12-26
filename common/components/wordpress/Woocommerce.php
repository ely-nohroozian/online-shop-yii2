<?php
namespace common\components\wordpress;

use Automattic\WooCommerce\Client;
use Automattic\WooCommerce\HttpClient\HttpClientException;

class Woocommerce
{

    protected $_wc;

    const SECTION_PRODUCTS = 'products';


    public function __construct()
    {
        $this->_wc = new Client(
            'https://www.example.com',
            getenv('WOOCOMMERCE_KEY'),
            getenv('WOOCOMMERCE_SECRET'),
            [
                'version' => 'wc/v3',
            ]
        );
    }

    /**
     * @param $endPoint
     * @param $arguments
     */
    public function __call($endPoint, $arguments)
    {
        $pieces = preg_split('/(?=[A-Z])/',$endPoint);
        $method = 'get';
        switch ($pieces[0]){
            case 'add':
                $method = 'post';
                $arg  = $arguments[0];
                break;
            case 'delete':
                $method = 'delete';
                $arg  = [];
                $pieces[] = '/'.$arguments[0];
                break;
            case 'deleteforce':
                $method = 'delete';
                $arg  = ['force' => true];
                $pieces[] = '/'.$arguments[0];
                break;
            case 'update':
                $method = 'put';
                $arg  = $arguments[1];
                $pieces[] = '/'.$arguments[0];
                break;
            case 'get':
                $method = 'get';
                $arg  = [];
                $pieces[] = '/'.$arguments[0];
                break;
            case 'list':
                $method = 'get';
                $arg  = [];
                break;
            default:
                die;
                break;
        }


        unset($pieces[0]);
        $endPoint = lcfirst(implode("", $pieces));

//        $woocommxerce->post('products', $data);
//        print("RUN: \n \$results = \$this->_wc->$method('$endPoint', \$arg);");die;
//die;
        eval("\$results = \$this->_wc->$method('$endPoint', \$arg);");


        return $results;


    }

}