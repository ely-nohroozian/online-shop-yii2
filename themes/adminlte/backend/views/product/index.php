<?php

use yii\widgets\ListView;
use yii\bootstrap4\ActiveForm;
use themes\adminlte\template\Html as HtmlTemplate;
?>

                    <?php
                    echo HtmlTemplate::Card(
                     \kartik\grid\GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => $searchModel,
                        'layout' => '{items}{pager}',
                        'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],
                            [
                                'attribute' => 'defaultImage',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    return "<img height=50 src='".$model->defaultImage."'>";
                                }
                            ],
                            'name',
                            [
                                'attribute' => 'price',
                                'value' => function ($model) {
                                    return number_format($model->price);
                                }
                            ],
                            [
                                'format' => 'raw',
                                'attribute' => 'stock',
                                'value' => function ($model) {
                                    return ($model->stock > 0)?"<span class='text-success'>موجود در انبار (".$model->stock.")</span>":"<span class='text-danger'>ناموجود در انبار </span>" ;
                                }
                            ],
                            [
                                'attribute' => 'created_at',
                                'value' => function ($model) {
                                    return Yii::$app->jdate->date('Y-m-d',$model->created_at);
                                }
                            ],

                            ['class' => 'yii\grid\ActionColumn'],

                        ],
                    ]), 'محصولات');
                    ?>

<?php
$form = ActiveForm::begin();
?>


<?php ActiveForm::end(); ?>