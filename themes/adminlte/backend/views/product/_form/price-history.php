<?php
use dosamigos\chartjs\ChartJs;
use practically\chartjs\Chart;

if(!$model->isNewRecord){
$price = \common\models\product\ProductPriceHistory::find()->andWhere(['product_id' => $model->id])->orderBy('created_at asc')->all();
$priceList = $timeList = [];
foreach ($price as $p){
    $priceList[] = ($p->price);
    $timeList[] = Yii::$app->jdate->date("Y/m/d", $p->created_at);

}

?>
    <?php
//     echo Chart::widget([
//        'type' => Chart::TYPE_LINE,
//         'labels' => $timeList,
//
//         'datasets' => [
//            [
//                'label' => "قیمت",
//                'data' => $priceList
//            ]
//        ]
//    ]);
    ?>
<?php
//= ChartJs::widget([
//    'type' => 'line',
//    'options' => [
//        'height' => '100px',
//        'width' => 50,
//        'responsive' => true,
//    ],
//    'data' => [
//        'labels' => $timeList,
//        'datasets' => [
//
//            [
//                'label' => "قیمت",
//                'backgroundColor' => "rgba(255,99,132,0.2)",
//                'borderColor' => "rgba(255,99,132,1)",
//                'pointBackgroundColor' => "rgba(255,99,132,1)",
//                'pointBorderColor' => "#fff",
//                'pointHoverBackgroundColor' => "#fff",
//                'pointHoverBorderColor' => "rgba(255,99,132,1)",
//                'data' => $priceList
//            ]
//        ]
//    ]
//]);

?>
<?php
}
?>