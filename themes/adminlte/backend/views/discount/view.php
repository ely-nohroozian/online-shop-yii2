<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\product\Discount */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'تحفیفات', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="row wrapper border-bottom white-bg page-heading">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('ویرایش', ['create', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('حذف', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'ایا از حذف اطمینان دارید؟',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'type',
                'value' => function ($model) {
                    return $model->getDiscountsName();
                }
            ],
            [
                'attribute' => 'model_id',
                'value' => function ($model) {
                    if ($model->type == \common\models\product\Discount::TYPE_CATEGORY) {
                        $catsIds = \common\models\product\DiscountId::find()->where(['discount_id' => $model->id])->indexBy(['id'])->all();;
                        $catName = "";
                        foreach ($catsIds as $c) {
                            $catName .= \common\models\Category::findOne(['id' => $c])->name . ' ';
                        }
                        return $catName;

                    }
                    if ($model->type == \common\models\product\Discount::TYPE_PRODUCT) {
                        $productsIds = \common\models\product\DiscountId::find()->where(['discount_id' => $model->id])->indexBy(['id'])->all();
                        $productName = "";
                        foreach ($productsIds as $p) {
                            $productName .= \common\models\product\Product::findOne(['id' => $p])->name . ' ';
                        }
                        return $productName;
                    }
                    if ($model->type == null) {
                        return "";
                    }
                }
            ],
            [
                'attribute' => 'status',
                'value' => function ($model) {
                    return $model->getStatusName();
                }
            ],
            [
                'attribute' => 'amount',
                'value' => function ($model) {
                    if ($model->isPercentage == 0) {
                        return $model->amount . ' تومان';
                    } else {
                        return $model->amount . 'درصد';
                    }
                }
            ],
            [
                'attribute' => 'created_at',
                'value' => function ($model) {
                    return Yii::$app->jdate->date("y/m/d", $model->created_at);
                },
            ],
            [
                'attribute' => 'expired_at',
                'value' => function ($model) {
                    return Yii::$app->jdate->date("y/m/d", $model->expired_at);
                },
            ],

        ],
    ]) ?>

</div>
