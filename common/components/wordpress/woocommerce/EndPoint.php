<?php

namespace common\components\wordpress\woocommerce;

class EndPoint {

    protected $data=[];

    public function __set($name, $value)
    {
        $this->setAttribute($name, $value);
    }

    public function toArray(){
        return $this->data;
    }

    public function setAttribute($name, $value){
        $this->data[$name] = $value;
    }

    public function setAttributes($attr){
        $this->data = array_merge($this->data, $attr);
    }

}