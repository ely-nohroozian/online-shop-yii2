<?php

namespace common\components\chorkte\object;

use common\components\chorkte\api\ApiAbstract;
use common\components\chorkte\api\Person;
use common\components\chorkte\api\Product;
use common\components\chorkte\api\Factor;
class ChortkeObject
{
    protected $attributes = [];

    protected $validator = [
        'accountingCode' => 'string',
        'isProduct' => 'int',
    ];

    protected $mainFields = [];

    /**
     * @var ApiAbstract
     */
    protected $api;

    public function __construct()
    {
        $this->api = $this->getApiObject();
    }

    protected function getApiObject(){
        $objectName = new \ReflectionClass($this);
        $class = '\common\components\chorkte\api\\'.$objectName->getShortName();
        return (new $class);

    }
    public function __call($name, $arguments)
    {
        if(substr($name, 0, 3) == 'set'){
            $name = lcfirst(substr($name,3));
            $this->attributes[$name] = current($arguments);
        }
    }

    public function getId(){
        return $this->getAttribute('accountingCode');
    }
    public function getAttribute($attributeName, $default = null){
        return $this->attributes[$attributeName]??$default;
    }
    public function getAttributes(): array
    {
        $this->validator();
        $params =[];
        $params['main']['active'] = true;
        $params['others'] = [];
        foreach ($this->attributes as $index => $value){
            if(in_array($index,$this->mainFields)){
                $params['main'][$index] = $value;
            }else{
                $params['others'][] = [$index=> $value];
            }
        }
        return ($params);
    }

    public function CreateOrUpdate(){
        $result = $this->Find($this->getId());
        $this->api->updateOrCreate($result['id']??null, $this);
//        var_dump($this->getAttributes());
        //$find = $this->find()
    }

    public static function Find($id){
        $current = new static('',$id);
        return $current->api->find($id);
    }
    public function Create(){
        return $this->api->post($this);
    }

    public function Update($id){
        return $this->api->put($id, $this, 'put');
    }

    public function Delete($id){
        return $this->api->delete($id);
    }

    public function validator(){

        foreach ($this->validator as $field => $rule){
            if(isset($this->attributes[$field])){
                switch ($rule){
                    case 'string':
                        $this->attributes[$field] = "".$this->attributes[$field];
                        break;
                    case 'int':
                        $this->attributes[$field] = (int) $this->attributes[$field];
                        break;
                }

            }
        }
    }

}
