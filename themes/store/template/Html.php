<?php


namespace themes\store\template;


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

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="cardPanel">
                    <div class="cardHeader">
                        <div class="orderItemHeaderR">
                            <h5><?=$headTitle?></h5>
                        </div>
                        <div class="orderItemHeaderL">
                            <?php
                            if(isset($options['head']['tools'])){
                                echo "<div >";
                                foreach ($options['head']['tools'] as $tools){
                                    echo $tools;
                                }
                                echo "</div>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="cardBody <?=isset($options['body']['class'])?$options['body']['class']:"";?>" >
                            <?=$content?>
                    </div>
                </div>
            </div>

        </div>


        <?php
       $content =  ob_get_contents();
       ob_end_clean();
       return $content;
    }
}