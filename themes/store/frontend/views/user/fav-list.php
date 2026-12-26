<?php

use \themes\store\template\Html as HtmlTemplate;
use yii\widgets\ListView;
?>
    <div class="row">
        <div class="col-lg-12">
            <div class="content-section default">
                <div class="row">
                    <div class="col-12">
                        <?php
                        if ($dataProvider->count) {
                           echo  ListView::widget([
                                'dataProvider' => $dataProvider,
                                'itemView' => '_fav_product_box.php',
                                'options' => [
                                    'tag' => 'div',
                                    'class' => 'col-12',
                                    'id' => 'list-wrapper',
                                ],
                                'itemOptions' => [
                                    'tag' => false,
                                ],
                                'layout' => "{items}\n{pager}",

                            ]);
                        } else {

                            $noContent =<<<HTML
                            <div class="cart-empty">
                                <div class="cart-empty-icon">
                                    <i class="now-ui-icons ui-2_favourite-28"></i>
                                </div>
                                <div class="cart-empty-title">هیچ محصولی انتخاب نشده!</div>
                            </div>
HTML;
                           echo  HtmlTemplate::Card($noContent, 'لیست علاقمندی ها');

                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php

$delFavUrl = \yii\helpers\Url::to(['user/del-fav']);
$jsFav = <<< JS
$("body").on("click" , ".btn-action-remove" , function(){
   var _favId = $(this).data('id');
    $.ajax({
        url: '$delFavUrl',
        type: 'POST',
        data: {
            _favId : _favId , 
        },
        success: function (data) {
        location.reload();
        },
        
    });
});
JS;
$this->registerJs($jsFav);