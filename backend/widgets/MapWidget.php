<?php


namespace backend\widgets;


use common\components\Widget;
use common\models\product\Product;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

class MapWidget extends Widget
{

    public $options;
    public $form;
    public $model;
    public $attribute;

    private $_layers = [];
    private $id;

    public function run()
    {
        $this->id = "map";
        if (isset($this->options['marker'])) {
            $this->addMakert(
                $this->options['marker']['lat'],
                $this->options['marker']['lng'],
            );
        }
        return $this->render('map', [
            'layers' => $this->_layers,
            'id' => $this->id,
            'model' => $this->model,
            'attribute' => $this->attribute,
            'form' => $this->form,
            'options' => $this->options,
        ]);
    }

    public function addMakert($lat, $lng, $options = [])
    {
        $markerId = "pointOptions";
        $options['draggable'] ??= false;
        $options['focusable'] ??= false;
        $options['areaInfo'] ??= false;


//            {
//                latlng: { lat: 36, lng: 55 },
//                options: { popup: { html: 'ساحل شرقی دریاچه ',  visible:true } },
//            },

        $this->_layers[] = "".$this->id.".createLayer('$markerId', 
            { 
                latlng: { lat: 36, lng: 52 }, 
//                options: { 
//                    draggable: " . (($options['draggable']) ? "true" : "false") . ",
//                    focusable: " . (($options['focusable']) ? "true" : "false") . ",
//                    areaInfo: " . (($options['areaInfo']) ? "true" : "false") . "
//                },
                style : {
                    src: 'https://www.example.com/static/files/7ab27ed3.svg',
                }
              }
        );";

    }

//    public function addPointer($lat, $lng, $image, $options)
//    {
//        $id = 'customIconPoint';
//        $width, $height
//        $x = "map.createLayer('$id', {
//        latlng: { lat: $lat, lng: $lng },
//        style: {
//            src: '$image',
//            size: { width: ".$options['width'].", height: ".$options['height']." },
//            angle: ".$options['angle'].",
//            className: '".$options['className']."',
//            html: '".$options['html']."',
//
//        },
//        });";
//    }

}