<?php
use \themes\store\components\ActiveForm;
use \common\models\product\ProductComments;
use \common\models\buy\Factor;
use \common\models\buy\Cart;
use yii\helpers\Url;
use \yii\bootstrap\Html;

$comments =  $model->comments;
if($comments == null){
    $comments = [];
}
$commentModel = new ProductComments();
?>

<div class="metaTab" data-id="3" style="">
    <h1>ثبت و مشاهده نظر در مورد محصول</h1>
    <div class="titlestyles2">
        <div class="style3"></div><div class="style4"></div>
    </div>
    <div class="sendComment">
        <?php
        $form = ActiveForm::begin([
              'id' => 'add-comment',
            'method' => 'POST',
            'action' => Url::to(['product/submit-comment', 'product_id' => $model->id])
        ]);
        ?>
        <div class="cmTextArea">
            <?php
            /*
            <div class="rates">
                <img src="assets/img/Group 26157.png"><img src="assets/img/Group 26157.png"><img src="assets/img/1828961.png"><img src="assets/img/1828961.png"><img src="assets/img/1828961.png">
            </div>
            */
            ?>
            <?=$form->field($commentModel, 'comment')->textarea(['placeholder' => 'نظر خودتان را بنویسید'])->label(false)?>
        </div>
        <button>ارسال نظر</button>
        <?php
        echo Html::hiddenInput('product_id', $model->id);
        ActiveForm::end();
        ?>

        <?php
        foreach ($comments as $comment){
            if(!empty($comment->user)){
                $user = $comment->user;
            }else{
                continue;
            }
        ?>
        <div class="commentsSection">
            <div class="commentSHeader">
                <img class="cmAvatar" src="<?=$user->avatarImage?>">
                <div>
                    <h5>
                        <?=$user->name?>
                    </h5>
                    <?php
                    $isBuyer = Cart::find()
                        ->innerJoinWith('factor')
                        ->andWhere(['product_id' => $model->id])
                        ->andWhere(['user_id' => $user->id])
                        ->andWhere([Factor::tableName().'.status' => Factor::STATUS_CANCELLED])
                        ->one();
                    if(!empty($isBuyer)){
                        echo "<span class=\"roletag\">خریدار</span>";
                    }
                    ?>

                    <i class="far fa-clock"></i><span><?=\Yii::$app->jdate->date('l j F Y ', $comment->created_at);?></span>
                    <?php /*
                    <div class="rates">
                        <img src="assets/img/Group 26157.png"><img src="assets/img/Group 26157.png"><img src="assets/img/1828961.png"><img src="assets/img/1828961.png"><img src="assets/img/1828961.png">
                    </div>
                     */
                    ?>
                </div>
            </div>
            <p>
                <?=$comment->comment?>
            </p>
        </div>
        <?php
        }
        ?>
    </div>
</div>

<?php
$addToCartJs = <<< JS

$('#add-comment').on('beforeSubmit', function(e) {
    var form = $(this);
    var formData = form.serialize();
    
    $.ajax({
        url: form.attr("action"),
        type: form.attr("method"),
        data: formData,
        success: function (data) {
            var _icon = 'success';
            var _text = 'نظر شما با موفقت ارسال شد ؛';
            if(data.status != true){
                var _icon = 'warning';
                var _text = 'خطا در ثبت اطلاعات';             
            }else{
                form.trigger('reset');
            }
           /* 
            swal(_text, {
                timer: 3000,
                 icon: _icon,
              buttons: {
                cancel: "اتمام خرید",
                catch: {
                  text: "ادامه خرید",
                  value: "catch",
                },
                defeat: true,
              },
            })
            .then((value) => {
              switch (value) {
             
                case "defeat":
                  window.location = '';
                  break;
                default:
                case "catch":
                  break;
              }
            });
            */
            swal({
                icon: _icon,
                text: _text,
                buttons:false,
                // showConfirmButton: false,
                timer: 3000
            });
        }
    });
}).on('submit', function(e){
    e.preventDefault();
});
JS;

$this->registerJs($addToCartJs);
