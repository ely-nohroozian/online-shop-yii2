<?php

use common\components\shop\DiscountComponent;
use common\components\shop\BascketComponent;
use yii\helpers\Url;
use \yii\widgets\ActiveForm;
use \common\models\buy\Factor;

if (!empty($results)) { ?>
    <?php
    $form = ActiveForm::begin()
    ?>
    <div class="container">
        <div class="cart">
            <div class="cartContent">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-3">
                            <?= $this->render('views/_steps', ['currentStep' => 4]) ?>
                        </div>
                        <div class="col-lg-9">
                            <div class="cartList">
                                <div class="offerSection">
                                    <div class="offerR">
                                        <div class="offbox">
                                            <h5>%</h5>
                                            <h6>کد تخفیف</h6>
                                        </div>
                                        <div>
                                            <input id="offCode" type="text" placeholder="کد تخفیف خود را وارد نمایید"/>
                                        </div>
                                        <a id="offCode_status" class="btn btn-secondary">بررسی</a>
                                    </div>
                                    <div class="off-message">کد تخفیف معتبر نمی باشد</div>
                                    <div class="offerL" style="visibility: hidden">
                                        <h5>40.000<span>تومان</span></h5><i class="fa fa-check"></i>
                                    </div>
                                </div>

                                <?= $this->render('views/_sendMethod') ?>

                                <?= $this->render('views/_factor') ?>

                                <?= $this->render('views/_mobileFactor') ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <?php
    $form::end();

    $offUrl = Url::to(['cart/check-off']);
    $js = <<<JS

 updateFactor = function(factor){
      $('#factor_total').html(factor.total+"  <span>تومان</span>");
      // $('.offerL h5').html(factor.off+" <span>تومان</span>");
      $('#factor_discount').html(factor.discount+" <span>تومان</span>");
      $('#factor_price').html(factor.amount+"  <span>تومان</span>");
      if(factor.chargeable){
          $(".chargeable_section").show();
          $('#factor_chargeable').html(factor.chargeable+"  <span>تومان</span>")    
      }else{
          $(".delivery_section").hide();
      }
      
      if(factor.delivery){
          $(".delivery_section").show();
          $('#factor_delivery').html(factor.delivery+"  <span>تومان</span>")    
      }else{
          $(".delivery_section").hide();
      }
      
      $('#factor_price').html(factor.amount+"  <span>تومان</span>");
    }

$('#offCode_status').click(function(){
    var offcode = $('#offCode').val();
    if(offcode != ""){
        $.getJSON('$offUrl', {off : offcode}, function(result) {
            
          if(result.status == 1){
              $('.off-message').hide();
              $('#offCode').css('background-color', '#f5fbe9');
              // $('.offerL').css('visibility', 'visible');
              updateFactor(result.factor)
              
          }else{
              // $('.offerL').css('visibility', 'hidden');
              $('.off-message').show();
              $('#offCode').css('background-color', '#fff4f4')
          }
        }) 
    }
})
JS;

    $this->registerJs($js);

} ?>


