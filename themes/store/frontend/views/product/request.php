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
                    کاربر گرامی ؛ در صورتی که محصول مورد نظر شما در پرتال موجود نمی باشد میتوانید درخواست خود را از
                    طریق فرم زیر برای ما ارسال فرمایید .
                    <ol>
                        <li class="my-2">در صورتی که تصویری از محصول مورد نظر دارید تصویر مورد نظر را برای ما ارسال ارسال فرمایید </li>
                    </ol>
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
                            <label for="exampleFormControlInput1" class="form-label">نام محصول</label>
                            <?= Html::activeTextInput($model, 'product_name', ['class' => "form-control"]) ?>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">تصویر محصول</label>
                            <?= Html::activeFileInput($model, 'imageFiles', ['class' => "form-control"]) ?>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label"> توضیحات </label>
                            <?= Html::activeTextarea($model, 'description', ['class' => "form-control", 'rows' => 6]) ?>
                        </div>
                    </div>
                    <div class="col-lg-12 text-end">
                        <input type="submit" value="ثبت درخواست" class="btn btn-success">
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
