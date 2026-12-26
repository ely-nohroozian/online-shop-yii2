<?php

use Codeception\Module\Yii2;
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;
use yii\widgets\Breadcrumbs;

?>
    <div class="container-fluid">
        <div class="main products">
            <?= Breadcrumbs::widget([
                'homeLink' => [
//                    'label' => '<i class="fa fa-home"></i><span>صفحه اصلی</span> ',
                    'label' => 'صفحه اصلی ',
                    'url' => Yii::$app->homeUrl,
                    'encode' => false// Requested feature
                ],

                'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
            ])
            ?>
        </div>
        
        <?php
        $form = ActiveForm::begin();
        ?>

        <div class="row">
            <div class="col-lg-12">
                <div class="alert alert-info font-weight-light">
                    کاربر گرامی ؛ در صورت نارضایتی می توانید نظر خود را با مدیران مجموعه به اشتراگ بگذارید
                    <br>
                    و یا در صورت تمایل با شماره دفتر مرکزی تماس حاصل نمایید
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">

                <div class="row">
                    <?php
                    if (Yii::$app->user->isGuest){
                    ?>
                    <div class="col-lg-2">
                        <div class="mb-3 ">
                            <label for="exampleFormControlInput1" class="form-label"> نام و نام خانوادگی</label>
                            <?= Html::activeTextInput($model, 'name', ['class' => "form-control"]) ?>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="mb-3 ">
                            <label for="exampleFormControlInput1" class="form-label"> شماره تماس </label>
                            <?= Html::activeTextInput($model, 'mobile', ['class' => "form-control"]) ?>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <?php
                        } else {
                            echo '<div class="col-lg-9">';
                        }
                        ?>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">عنوان</label>
                            <?= Html::activeTextInput($model, 'product_name', ['class' => "form-control", 'required' => 'required']) ?>
                        </div>
                    </div>


                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label"> متن </label>
                            <?= Html::activeTextarea($model, 'description', ['class' => "form-control", 'rows' => 6, 'required' => 'required']) ?>
                        </div>
                    </div>
                    <div class="col-lg-12 text-end">
                        <input type="submit" value="ثبت شکایت" class="btn btn-success">
                    </div>
                </div>
            </div>
        </div>
        
        <?php
        ActiveForm::end();
        ?>
    </div>

<?php
$js = <<<JS
JS;

$this->registerJS($js);
