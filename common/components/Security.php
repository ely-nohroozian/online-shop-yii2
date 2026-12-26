<?php


namespace common\components;


class Security
{

    public static function filterString($str)
    {
        $Ptn = "/[^‎ضصثقفغعهخحجچپگکمنتالبیسشظطزرذدئوژ؀؁؂؃؄؅؆؇؈؉؊؋،؍؎؏ؐؑ؛؞؟ؠءآأؤإئابةۃتثجحخدذرزسشصضطظعغػؼؽؾؿفقكلمنڽهوىيۑًٌ\/٠١٢٣٤٥٦٧٨٩٪٫٬ٖٖ٭ٮٯٰٱٲٳٴٵٶٷٸٹٺٻټٽپٿڀځڂڃڄڅچڇڈډڊڋڌڍڎڏڐڑڒړڔڕږڗژڙښڛڜڝڞڟڠڡڢڣڤڥڦڧڨکڪګڬڭڮگڰڱڲڳڴڵڶڷڸڹںڻڼھڿۀہۂۄۅۆۇ,a-zA-Z0-9 ًٌۀآـ«»\n۱۲۳۴۵۶۷۸۹۰١٢٣٤٥٦٧٨٩٠:.@,‌؛،ةيؤإأء_؟!]/";
        $Upr = array("A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M", "N", "O", "P", "Q", "R", "S", "T", "U", "V", "W", "X", "Y", "Z");
        $Lvr = array("a", "b", "c", "d", "e", "f", "g", "h", "i", "j", "k", "l", "m", "n", "o", "p", "q", "r", "s", "t", "u", "v", "w", "x", "y", "z");
        $Flr = array("select", "where", "or", "and", "join", "true", "from", "like", "group", "=");
        return $string1 = stripslashes(str_replace($Upr, $Lvr, str_replace($Flr, "", stripslashes(preg_replace($Ptn, "", $str)))));
    }

    public static function encrypt($data, $secretKey){
        return \Yii::$app->getSecurity()->encryptByPassword($data, $secretKey);
    }

    public static function decrypt($data, $secretKey){
        return \Yii::$app->getSecurity()->decryptByPassword($data, $secretKey);
    }

    public static function getEncryptWeek($data){
        $key = "P3r_".date("W");
        return base64_encode(self::encrypt($data, $key));
    }

    public static function getDecryptWeek($data){
        $key = "P3r_".date("W");
        return self::decrypt(base64_decode($data), $key);
    }
}