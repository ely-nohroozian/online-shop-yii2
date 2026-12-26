<?php

use yii\helpers\Html;
use kartik\form\ActiveForm;
use kartik\file\FileInput;
use themes\adminlte\template\Html as TemplateHTML;
use \common\models\Category;
use \yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $model common\models\product\Product */
/* @var $form yii\widgets\ActiveForm */
?>
<?php

//['in', 'id', array_keys(Yii::$app->shop->getShopCategory())]
$categories = ArrayHelper::map(
        Category::find()
//            ->where()
                        ->orderBy('name asc')
            ->all()
        , 'id', 'name');

?>
<?php $form = ActiveForm::begin([
//        'successCssClass' => 'is-valid',
//        'errorCssClass' => 'is-invalid',

//        'fieldConfig' => [
//            'inputOptions' => ['class' => ['widget' => 'input-field']]
//        ],
//        'options' => [
//            'style' => 'width:100%',
//
//            'enableClientValidation' => false
//        ]
    ]
);
?>


<div class="row">
    <div class="col-12">
        <article class="product mb-0 py-2">
            <div class="row">
                <div class="col-md-12 text-left">
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-floppy-o" aria-hidden="true"></i>
                        ذخیره
                    </button>
                </div>
            </div>
        </article>
        <?= TemplateHTML::Card($this->render('_form/main', compact('model', 'form', 'categories'))) ?>
    </div>
</div>

<div class="row">
    <div class="container">
        <?php
        ob_start();
        ?>
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#tab-price-property"
                                        aria-expanded="false">قیمت گذاری</a></li>
            <li class="nav-item"><a class="nav-link " data-toggle="tab" href="#tab-description"
                                        aria-expanded="false">نقد و
                    بررسی</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-color" aria-expanded="true">رنگ
                    بندی</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-property" aria-expanded="false">ویژگی های
                    محصول</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-gallery" aria-expanded="true">گالری
                    تصاویر</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-related" aria-expanded="true">
                    محصولات مرتبط</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-names" aria-expanded="true">
                    نام ها</a></li>
<!--            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-price-history" aria-expanded="true">-->
<!--                    تاریخچه قیمت</a></li>-->
        </ul>

        <div class="tab-content">

            <div class="tab-pane" id="tab-color" role="tabpanel" aria-expanded="true">
                <article>
                    <?= $this->render('_form/color', compact('model', 'form')) ?>
                </article>
            </div>
            <div class="tab-pane " id="tab-property" role="tabpanel" aria-expanded="true">
                <article>
                    <?= $this->render('_form/property', compact('model', 'form')) ?>
                </article>
            </div>
            <div class="tab-pane " id="tab-gallery" role="tabpanel" aria-expanded="true">
                <?= $this->render('_form/gallery', compact('model', 'form')) ?>
            </div>
            <div class="tab-pane " id="tab-related" role="tabpanel" aria-expanded="true">
                <?= $this->render('_form/related', compact('model', 'form')) ?>
            </div>

            <div class="tab-pane " id="tab-description" role="tabpanel" aria-expanded="true">
                <article>
                    <?= $this->render('_form/description', compact('model', 'form')) ?>
                </article>
            </div>
            <div class="tab-pane " id="tab-names" role="tabpanel" aria-expanded="false">
                <article>
                    <?= $this->render('_form/other_names', compact('model', 'form')) ?>
                </article>
            </div>
            <div class="tab-pane " id="tab-price-history" role="tabpanel" aria-expanded="true">
                <article>
                    <?= $this->render('_form/price-history', compact('model', 'form')) ?>
                </article>
            </div>
            <div class="tab-pane active" id="tab-price-property" role="tabpanel" aria-expanded="true">
                <article>
                    <?= $this->render('_form/price-property', compact('model', 'form')) ?>
                </article>
            </div>


        </div>
        <?php
        $tabs = ob_get_contents();
        ob_end_clean();
        echo TemplateHTML::Card($tabs);
        ?>
    </div>
</div>

<?php ActiveForm::end(); ?>


