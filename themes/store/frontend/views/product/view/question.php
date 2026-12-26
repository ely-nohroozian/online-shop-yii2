<?php
use \themes\store\components\ActiveForm;
use \common\models\product\ProductComments;
use \common\models\buy\Factor;
use \common\models\buy\Cart;
use \common\models\product\ProductQuestions;
use \common\settings\Shop as ShopSetting;
use  \common\components\FileManager;
use yii\helpers\Url;
Use yii\bootstrap\Html;

/**
 * @var ProductQuestions[] $questions
 */

$questions =  $model
    ->getModel()
    ->getQuestions()->andWhere(['active' => 1])->andWhere(['reply_to' => null])->all();
if($questions == null){
    $questions = [];
}
$commentModel = new ProductQuestions();
?>

<div class="metaTab" data-id="4">
    <h1>پرسش و پاسخ</h1>
    <div class="titlestyles2">
        <div class="style3"></div><div class="style4"></div>
    </div>
    <div class="sendComment">
        <?php
        $form = ActiveForm::begin([
              'id' => 'add-question',
            'method' => 'POST',
            'action' => Url::to(['product/submit-question', 'product_id' => $model->id])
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
            <?=$form->field($commentModel, 'body')->textarea(['placeholder' => 'سوال خودتان در مورد مخصول را بنویسید'])->label(false)?>
        </div>
        <button>ارسال سوال</button>
        <?php
        echo Html::hiddenInput('product_id', $model->id);
        ActiveForm::end();
        ?>

        <?php
        foreach ($questions as $question){
            $user = $question->user;
            if(empty($user)){
                $logo = ShopSetting::getConfig('logo');
                $logoFile = FileManager::getFileUrl(current($logo->files), $logo->id);

                $avatarImage  = $logoFile;
                $user_name  = "";
                $user_id  = 0;
            }else{
                $avatarImage  = $user->avatarImage;
                $user_name  = $user->name;
                $user_id  = $user->id;
            }
        ?>
        <div class="commentsSection">
            <div class="commentSHeader">
                <img class="cmAvatar" src="<?=$avatarImage?>">
                <div>
                    <h5>
                        <?=$user_name?>
                    </h5>
                    <?php
                    $isBuyer = Cart::find()
                        ->innerJoinWith('factor')
                        ->andWhere(['product_id' => $model->id])
                        ->andWhere(['user_id' => $user_id])
                        ->andWhere([Factor::tableName().'.status' => Factor::STATUS_CANCELLED])
                        ->one();
                    if(!empty($isBuyer)){
                        echo "<span class=\"roletag\">خریدار</span>";
                    }
                    ?>

                    <i class="far fa-clock"></i><span><?=\Yii::$app->jdate->date('l j F Y ', $question->created_at);?></span>
                    <?php /*
                    <div class="rates">
                        <img src="assets/img/Group 26157.png"><img src="assets/img/Group 26157.png"><img src="assets/img/1828961.png"><img src="assets/img/1828961.png"><img src="assets/img/1828961.png">
                    </div>
                     */
                    ?>
                </div>
            </div>
            <p>
                <?=$question->body?>
            </p>
            <?php
            $replies = $question->answers;

            if(empty(!$replies)){
                foreach ($replies as $reply){
                    $replyUser = $reply->user;
                    if(empty($replyUser)){
                        $logo = ShopSetting::getConfig('logo');
                        $logoFile = FileManager::getFileUrl(current($logo->files), $logo->id);

                        $reply_avatarImage  = $logoFile;
                        $reply_user_name  = "";
                        $reply_user_id  = 0;
                    }else{
                        $reply_avatarImage  = $replyUser->avatarImage;
                        $reply_user_name  = $replyUser->name;
                        $reply_user_id  = $replyUser->id;
                    }
            ?>
                <div class="haveAnswer">
                    <?php /*
                    <div class="haveAnswerHeader">
                        <div></div>
                        <i class="fa fa-chevron-down" data-id="1"></i>
                    </div>
                     */
                    ?>
                    <div class="commentsSection cmbg2" data-id="1" >
                        <div class="commentSHeader">
                            <div class="RCmHeader">
                                <img class="cmAvatar" src="<?=$reply_avatarImage?>">
                                <div>
                                    <h5><?=$reply_user_name?></h5>
                                </div>
                            </div>

                        </div>
                        <p>
                            <?=$reply->body?>
                        </p>
                        <div class="rate">
                            <?php
                            $scores = $reply->getProductQuestionsScores()
                                ->select([new \yii\db\Expression('SUM(score) as sum_score'), 'score'])
                                ->groupBy('score')
                                ->indexBy('score')
                                ->asArray()
                                ->all();

                            ?>
                            <p>آیا این پاسخ برای شما مفید بوده؟
                                <a data-role="is_usefule" data-id="<?=$reply->id?>" data-score="1" class="btn btn-success">بله
                                    <?=(isset($scores[1])?"(".$scores[1]['sum_score'].")":"")?>
                                </a>
                                <a data-role="is_usefule" data-id="<?=$reply->id?>" data-score="-1" class="btn btn-danger">خیر
                                    <?=(isset($scores[-1])?"(".($scores[-1]['sum_score']*-1).")":"")?>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            <?php
                 }
            }
            ?>
        </div>
        <?php
        }
        ?>
    </div>
</div>
<?php
$usefulUrl = Url::to(['submit-question-score']);
$addToCartJs = <<< JS
$('[data-role=is_usefule]').click(function() {
    
    var form = $(this);
    var userData = {score:$(this).data('score'), id: $(this).data('id')};
    
    $.ajax({
        url: '$usefulUrl',
        type: 'post',
        data: userData,
        success: function (data) {
            var _icon = 'success';
            var _text = 'با تشکر از شما؛ نظر شما ثبت شد';
            if(data.status != true){
                var _icon = 'warning';
                if(data.message){
                    var _text = data.message;
                }else{
                    var _text = 'خطا در ثبت اطلاعات';             
                }
            }else{
                form.trigger('reset');
            }
            swal({
                icon: _icon,
                text: _text,
                buttons:false,
                timer: 3000
            });
        }
    });
}).on('submit', function(e){
    e.preventDefault();
});
$('#add-question').on('beforeSubmit', function(e) {
    var form = $(this);
    var formData = form.serialize();
    
    $.ajax({
        url: form.attr("action"),
        type: form.attr("method"),
        data: formData,
        success: function (data) {
            var _icon = 'success';
            var _text = 'سوال شما با موفقت ارسال شد ؛';
            if(data.status != true){
                var _icon = 'warning';
                 if(data.message){
                    var _text = data.message;
                }else{
                    var _text = 'خطا در ثبت اطلاعات';             
                }         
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
