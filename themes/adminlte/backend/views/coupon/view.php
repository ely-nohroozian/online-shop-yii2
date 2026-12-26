<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\product\Product;
use common\models\Category;
use common\models\User;

/* @var $this yii\web\View */
/* @var $model common\models\buy\Coupon */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'coupons', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="coupon-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('ویرایش', ['create', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('حذف', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'title',
            'code',
            'description:ntext',
            [
                'attribute' => 'discount_type',
                'value' => function ($model) {
                    return $model->getTypeName();
                },
            ],
            [
                'attribute' => 'amount',
                'value' => function ($model) {
                    return ($model->discount_type == 1 ? $model->amount . "%" : $model->amount);
                },
            ],
            [
                'attribute' => 'free_delivery',
                'value' => function ($model) {
                    return ($model->free_delivery == 1 ? "بله" : "خیر");
                },
            ],
            [
                'attribute' => 'first_buy',
                'value' => function ($model) {
                    return ($model->first_buy == 1 ? "بله" : "خیر");
                },
            ],
            [
                'attribute' => 'started_at',
                'value' => function ($model) {
                    return Yii::$app->jdate->date('H:i Y/m/d', $model->started_at);
                },
            ],
            [
                'attribute' => 'created_at',
                'value' => function ($model) {
                    return Yii::$app->jdate->date('H:i Y/m/d', $model->created_at);
                },
            ],
            [
                'attribute' => 'expired_at',
                'value' => function ($model) {
                    return Yii::$app->jdate->date('H:i Y/m/d', $model->expired_at);
                },
            ],
            [
                'attribute' => 'minimum_amount',
                'value' => function ($model) {
                    return (empty($model->minimum_amount) ? "نامحدود" : $model->minimum_amount);
                },
            ],
            [
                'attribute' => 'maximum_amount',
                'value' => function ($model) {
                    return (empty($model->maximum_amount) ? "نامحدود" : $model->maximum_amount);
                },
            ],

            [
                'attribute' => 'exclude_sale_items',
                'value' => function ($model) {
                    return ($model->exclude_sale_items == 1 ? "بله" : "خیر");
                },
            ],
            [
                'attribute' => 'exclude_package',
                'value' => function ($model) {
                    return ($model->exclude_package == 1 ? "بله" : "خیر");
                },
            ],
            [
                'attribute' => 'usage_limit',
                'value' => function ($model) {
                    return (empty($model->usage_limit) ? "نامحدود" : $model->usage_limit);
                },
            ],
            [
                'attribute' => 'usage_limit_per_user',
                'value' => function ($model) {
                    return (empty($model->usage_limit_per_user) ? "نامحدود" : $model->usage_limit_per_user);
                },
            ],


            [
                'attribute' => 'status',
                'value' => function ($model) {
                    return $model->getStatusName();
                },
            ],
            [
                'attribute' => 'products',
                'format' => 'raw',
                'value' => function ($model) {
                    $products = explode(",", json_decode($model->products, 1));
                    $productNames = "";
                    foreach ($products as $key => $value) {
                        $p = Product::findOne(['id' => $value]);
                        if (!empty($p)) {
                            $productNames .= "<span class='btn btn-success m-1'>" . $p->name . "</span>";
                        }

                    }
                    return $productNames;
                },
            ],
            [
                'attribute' => 'exclude_products',
                'format' => 'raw',
                'value' => function ($model) {
                    $products = explode(",", json_decode($model->exclude_products, 1));
                    $productNames = "";
                    foreach ($products as $key => $value) {
                        $p = Product::findOne(['id' => $value]);
                        if (!empty($p)) {
                            $productNames .= "<span class='btn btn-success  m-1' >" . $p->name . "</span>";
                        }
                    }
                    return $productNames;
                },
            ],
            [
                'attribute' => 'categories',
                'format' => 'raw',
                'value' => function ($model) {
                    $products = explode(",", json_decode($model->categories, 1));
                    $productNames = "";
                    foreach ($products as $key => $value) {
                        $p = Category::findOne(['id' => $value]);
                        if (!empty($p)) {
                            $productNames .= "<span class='btn btn-success  m-1'>" . $p->name . "</span>";
                        }
                    }
                    return $productNames;
                },
            ],
            [
                'attribute' => 'exclude_categories',
                'format' => 'raw',
                'value' => function ($model) {
                    $products = explode(",", json_decode($model->exclude_categories, 1));
                    $productNames = "";
                    foreach ($products as $key => $value) {
                        $p = Category::findOne(['id' => $value]);
                        if (!empty($p)) {
                            $productNames .= "<span class='btn btn-success  m-1'>" . $p->name . "</span>";
                        }
                    }
                    return $productNames;
                },
            ],
   [
                'attribute' => 'users',
                'format' => 'raw',
                'value' => function ($model) {
                    $products = explode(",", json_decode($model->users, 1));
                    $productNames = "";
                    foreach ($products as $key => $value) {
                        $p = User::findOne(['id' => $value]);
                        if (!empty($p)) {
                            $productNames .= "<span class='btn btn-success  m-1' >" . $p->mobile . "</span>";
                        }
                    }
                    return $productNames;
                },
            ],



        ],
    ]) ?>

</div>
