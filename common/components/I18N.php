<?php


namespace common\components;

use Yii;

class I18N extends \yii\i18n\I18N
{

    public function translate($category, $message, $params, $language){

        $tr = parent::translate($category, $message, $params, $language);

        if($tr == $message){
            $file = Yii::getAlias('@temp/translate_'.$category.'.php');
            if(file_exists($file)){
                $content = file_get_contents($file);
            }else{
                $content = "";
            }
            if(strpos($content, "'$message'") === false){
                if($tr == $message){
                    file_put_contents($file, "'$message' => '', \n" , FILE_APPEND);
                }
            }
        }


        return $tr;

    }

}