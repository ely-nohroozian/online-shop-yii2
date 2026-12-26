<?php

use \common\components\shop\BascketComponent;
use frontend\widgets\BasketControllerWidget;
use yii\helpers\Url;
use \common\components\FileManager;
use \frontend\widgets\MenuWidget;
use \kartik\form\ActiveForm;
use \yii\helpers\Html;

?>
<header class="main-header default">
    <div class="container">
        <div class="row">
            <div class="col-lg-2 col-md-3 col-sm-4 col-5">
                <div class="logo-area default">
                    <a href="#">
                        <img src="<?= $baseImagePath ?>/logo.png" alt="">
                    </a>
                </div>
            </div>
            <div class="col-lg-6 col-md-5 col-sm-8 col-7">
                <div class="search-area default">
                    <?php
                    $form = ActiveForm::begin([
                        'options' => ['class' => 'search'],
                        'action' => Url::to(['product/index']),
                    ]);
                    echo Html::activeTextInput(new \common\models\product\ProductSearch(), 'name', ['class' => '', 'placeholder' => 'نام کالا، برند و یا دسته مورد نظر خود را جستجو کنید…']);
                    ?>
                    <?php
                    $defaultSearch = Url::to(['']);
                    $searchUrl = Url::to(['']);
                    $JS = <<<KS
var bestPictures = new Bloodhound({
  datumTokenizer: Bloodhound.tokenizers.obj.whitespace('value'),
  queryTokenizer: Bloodhound.tokenizers.whitespace,
  prefetch: '$defaultSearch',
  remote: {
    url: '$searchUrl',
  }
});

$('#remote .typeahead').typeahead(null, {
  name: 'best-pictures',
  display: 'value',
  source: bestPictures
});
KS;
                    $this->registerJs($JS);

                    ?>
                    <button type="submit"><img src="<?= $baseImagePath ?>/search.png" alt=""></button>
                    <?php ActiveForm::end(); ?>

                </div>
            </div>
            <div class="col-md-4 col-sm-12">
                <?php
                if (Yii::$app->user->isGuest) { ?>
                    <div class="user-login dropdown">
                        <a href="#" class="btn btn-neutral dropdown-toggle" data-toggle="dropdown"
                           id="navbarDropdownMenuLink1">
                            ورود / ثبت نام
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink1">
                            <div class="dropdown-item">
                                <a href="<?= Url::to(['site/login']) ?>" class="btn btn-info">ورود
                                    به <?= Yii::$app->shop->getName() ?></a>
                            </div>
                            <div class="dropdown-item font-weight-bold">
                                <span>کاربر جدید هستید؟</span> <a class="register"
                                                                  href="<?= Url::to(['site/signup']) ?>">ثبت‌نام</a>
                            </div>
                        </ul>
                    </div>

                <?php } else { ?>
                    <div class=" dropdown">
                        <a href="<?= Url::to(['user/index']) ?>">
                            ورود به پنل کاربری
                            <i class="fa fa-user"></i>
                        </a>

                    </div>
                <?php } ?>
                <?= BasketControllerWidget::widget(); ?>
            </div>
        </div>
    </div>
    <?= MenuWidget::widget() ?>
</header>
