<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\product\ProductRequested */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Product Requesteds'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="product-requested-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>

        <?php /*
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
          ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ])  */ ?>

    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
//            'id',
//            'user_id',
            'description:ntext',
            'active:ntext',
            [
                'attribute' => 'admin_description',
                'format' => 'raw',
                'label' => 'جواب درخواست ',
                'value' => function ($model) {
                    return empty($model->admin_description)?'<i>منتظر تایید مدیریت</i>':$model->admin_description;
                }
            ],
            'admin_description:ntext',
        ],
    ]) ?>

    <?= $this->render('gallery', ['model' => $model]); ?>

</div>
