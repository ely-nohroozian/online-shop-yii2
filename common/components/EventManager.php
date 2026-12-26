<?php

namespace common\components;

use common\models\Events;

class EventManager
{
     const EVENT_COMPLETE_BUY = 'EVENT_COMPLETE_BUY';
     public static function RunEvent($eventName, $options = []){
        $events = Events::find()->andWhere(['event' => $eventName])->all();
        foreach ($events as $event){
            try{
                (new $event->class)->fire($options);
            }catch (\Exception $e){
                echo $e->getMessage();
            }
        }
     }
}