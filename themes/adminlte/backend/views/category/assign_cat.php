<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $model \common\models\CategoryProperty */

$propertyName = \common\models\property\PropertyName::findOne(['id' => Yii::$app->request->get('id')])->name;
$this->title = 'تخصیص دسته بندی به ویژگی ' . $propertyName;
$this->params['breadcrumbs'][] = $this->title;

$cats = \yii\helpers\ArrayHelper::map(\common\models\Category::find()
    ->where(['parent_id' => null])
    ->all(), 'id', 'name')
?>
<div class="row wrapper border-bottom white-bg page-heading">
        <p class="pull-left">
            <?= Html::a('بازگشت <i class="fa fa-chevron-left"></i>', ['property'], ['class' => 'btn btn-warning']) ?>
        </p>
        <?php $form = \yii\widgets\ActiveForm::begin(); ?>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'category_id')->widget(\kartik\select2\Select2::classname(), [
                    'data' => $cats,
                    'options' => ['placeholder' => 'انتخاب دسته بندی', 'dir' => 'rtl', 'multiple' => true],
                    'pluginOptions' => [
                        'allowClear' => true,
                        'tags' => true
                    ],
                ])->label() ?>
            </div>
        </div>


        <div class="form-group">
            <?= Html::submitButton('ذخیره', ['class' => 'btn btn-success']) ?>
        </div>

        <?php \yii\widgets\ActiveForm::end(); ?>





        <h4>
            لیست دسته بندی های تخصیص داده شده به ویژگی :

        </h4>

        <?= \kartik\grid\GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                'category.name',

                ['class' => 'yii\grid\ActionColumn',
                    'template' => '{delete}',
                    'buttons' => [
                        'delete' => function ($url, $model) {
                            return Html::a('<span class="btn btn-danger btn-xs"><i class="fa fa-trash "></i></span>', $url, [
                                'title' => 'حذف',
                                'data-pjax' => "0",
                                'data-confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                                'data-method' => "post"
                            ]);
                        },


                    ],
                    'urlCreator' => function ($action, $model, $key, $index) {
                        switch ($action) {

                            case 'delete':
                                return \yii\helpers\BaseUrl::toRoute(['delete-assign', 'catId' => $model->category_id, 'propertyId' => $model->property_id]);
                                break;


                        }
                    }
                ],
            ],
        ]); ?>

</div>

