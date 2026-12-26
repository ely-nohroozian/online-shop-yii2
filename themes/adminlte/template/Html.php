<?php


namespace themes\adminlte\template;


use yii\helpers\Url;

class Html
{
    public static function BreadCrumb($nav = []){
        $html = "<ol class=\"breadcrumb float-sm-right\">";
        $current = end($nav);
        array_pop($nav);
        foreach ($nav as $link){
            $html .= '<li class="breadcrumb-item"><a href="'.Url::to($link['url']).'">'.$link['label'].'</a></li>';
        }
        $html .= '<li class="breadcrumb-item active">'.(is_string($current))?$current:$current['label'].'</li>';
        $html .= "</ol>";

        return $html;
    }
    public static function Card($content, $headTitle = false, $options = []){
        ob_start();
        ?>
        <div class="card">
            <?php
            if($headTitle !== false){
            ?>
            <div class="card-header <?=isset($options['head']['class'])?$options['head']['class']:"";?>">
                <h3 class="card-title"><?=$headTitle?></h3>
                <?php
                if(isset($options['head']['tools'])){
                    echo "<div class='card-tools'>";
                    foreach ($options['head']['tools'] as $tools){
                        echo $tools;
                    }
                    echo "</div>";
                }
                ?>
            </div>
            <?php } ?>
            <div class="card-body <?=isset($options['body']['class'])?$options['body']['class']:"";?>">
                <?=$content?>
            </div>
        </div>
        <?php
       $content =  ob_get_contents();
       ob_end_clean();
       return $content;
    }
}