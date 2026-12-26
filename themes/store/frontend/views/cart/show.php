<?php

use common\components\shop\BascketComponent;
use yii\bootstrap\ActiveForm;

if (!empty($results)) {
    ?>

    <div class="container">
        <div class="cart">
            <div class="cartContent">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-3">
                            <?= $this->render('views/_steps', ['currentStep' => 1]) ?>
                        </div>
                        <div class="col-lg-9">
                            <?php
                            $form = ActiveForm::begin();
                            ?>
                            <div class="cartList">

                                <?=$this->render('views/_basket', ['results' => $results, 'form' => $form])?>

                                <?=$this->render('views/_factor')?>
                                <?php
                                ActiveForm::end();
                                ?>
                                <?=$this->render('views/_mobileFactor')?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
$js =<<<JS
$(document).ready(function () {

    numberWithCommas = function(x) {
        return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }
    
    _cal = function(){
        var _total = 0;
        var _discount = 0;
        $(".cartCount input[data-price]").each(function() {
          _total += $(this).val() * $(this).data('price');
          _discount += $(this).val() * $(this).data('discount');
        })
        var final = _total - Math.abs(_discount);  
        
        $('#factor_price').html(numberWithCommas(_total) + " <span>تومان</span>")
        $('#factor_discount').html(numberWithCommas(_discount) + " <span>تومان</span>")
        $('#factor_total').html(numberWithCommas(final) + " <span>تومان</span>")
    }

          
    $(".cartCount i.fa-minus").click(function () {
        var id = $(this).data('id');
        $(".cartItem[data-id='"+id+"'] .cartCount input").val(function (i, oldval) {
            return --oldval;
        });
        if ($(".cartItem[data-id='" + id + "'] .cartCount input").val() == 0) {
            $(this).hide();
            $(".cartItem[data-id='" + id + "'] .cartCount i.fa-trash-alt").show();
        }
        _cal()
    });
    
    $(".cartCount i.fa-plus").click(function () {
        var id = $(this).data('id');
        $(".cartItem[data-id='" + id + "'] .cartCount input").val(function (i, oldval) {
            return ++oldval;
        });
        if ($(".cartItem[data-id='" + id + "'] .cartCount input").val() > 0) {
            $(".cartItem[data-id='" + id + "'] .cartCount i.fa-trash-alt").hide();
            $(".cartItem[data-id='" + id + "'] .cartCount i.fa-minus").show();
        }
        _cal()
    });
    
    $(".cartCount i.fa-trash-alt").click(function () {
        var id = $(this).data('id');
        $(".cartItem[data-id='" + id + "']").remove();
        _cal()
    });
});
JS;

$this->registerJs($js);

} ?>

<?php

