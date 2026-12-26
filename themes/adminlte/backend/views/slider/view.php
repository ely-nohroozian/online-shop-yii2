<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use themes\adminlte\template\Html as HtmlTemplate;

/* @var $this yii\web\View */
/* @var $model common\models\general\Slider */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Sliders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="row wrapper border-bottom white-bg page-heading">

    <div class="col-12 mb-3">
        <?= Html::a('ویرایش', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('اضافه کردن عکس', ['add', 'sliderId' => $model->id], ['class' => 'btn btn-success']) ?>
        <?= Html::a('حذف', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'ایا از حذف اطمینان دارید؟',
                'method' => 'post',
            ],
        ]) ?>
    </div>
    <div class="col-12 mb-3">
    <?= HtmlTemplate::Card(DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            [
                'attribute' => 'status',
                'value' => function ($model) {
                    return $model->getStatusName();
                }
            ],

        ],
    ])) ?>
    </div>


    <?php
    ob_start();
    ?>
    <div class="row">
        <?php
        $sliderImages = \common\models\general\SliderItems::findAll(['slider_id' => $model->id]);
        if ($sliderImages) {
            foreach ($sliderImages as $image) { ?>
                <div class="col-md-4">
                    <div class="ibox float-e-margins">
                        <div>
                            <div class="ibox-content no-padding border-left-right">
                                <img alt="image" class="img-thumbnail" src="<?= $image->imageUrl ?>">
                            </div>
                            <div class="ibox-content profile-content">
                                <h4>
                                    <strong>
                                        <?= $image->title ?></strong>
                                </h4>
                                <?= Html::a('ویرایش'.'<i class="fa fa-edit"></i>' ,\yii\helpers\Url::to(['slider/edit-slid' , 'id' =>$image->id]) ,['class' => ' btn btn-info'])?>
                                <?= Html::a('حذف'.'<i class="fa fa-trash"></i>' ,\yii\helpers\Url::to(['slider/del-slid' , 'id' =>$image->id]) ,['class' => ' btn btn-danger']) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php }
        }
        ?>
    </div>
    <?php
    $content = ob_get_contents();
    ob_end_clean();?>
    <div class="col-12 mb-3">
    <?=HtmlTemplate::Card($content, 'تصاویر') ?>
    </div>

</div>
