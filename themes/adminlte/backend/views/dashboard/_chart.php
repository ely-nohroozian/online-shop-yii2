<?php

use common\models\buy\Factor;
use dosamigos\chartjs\ChartJs;

/**
 * @var $day int
 */


$targetDay = Yii::$app->jdate->date('Y-m-d', strtotime("-".($day)." day"));
$factor = Factor::find()
            ->andWhere(['>=', 'updated_at', strtotime("-".($day+1)." day")])
    ->all();
$factorCharts = [];
$dateList = [];
foreach ($factor as $f){
    $_fcDate = Yii::$app->jdate->date('Y-m-d', $f->updated_at);
    if(!isset($factorCharts[$f->status][$_fcDate])){
        $factorCharts[$f->status][$_fcDate] = 1;
    }else{
        $factorCharts[$f->status][$_fcDate]++;
    }
    $dateList[] = $_fcDate;

}

$totalSum = [];
foreach ($factorCharts as $status => $data){
    foreach ($dateList as $_d){
        foreach (Factor::getStatuses() as $k => $title){
            if(!isset($factorCharts[$k][$_d])){
                $factorCharts[$k][$_d] = 0;
                if(isset($data[$_d])){
                    $totalSum[$_d][$k] = $data[$_d];
                }else{
                    $totalSum[$_d][$k] = 0;
                }
            }
        }
    }
    ksort($factorCharts[$status]);
}

if(empty($factorCharts)){
    ?>
    <p class="text-center"><i>آماری در این تاریح موجود نمی باشد</i></p>
    <?php
}else {
    echo ChartJs::widget([
        'type' => 'line',
        'options' => [
            'responsive' => true,
            'height' => 100,
//        'width' => 400
        ],
        'data' => [
            'labels' => array_keys($factorCharts[Factor::STATUS_PENDING]),
            'datasets' => [
//            [
//                'label' => "تعداد درخواست ها",
//                'backgroundColor' => "rgba(179,181,198,0.2)",
//                'borderColor' => "rgba(179,181,198,1)",
//                'pointBackgroundColor' => "rgba(179,181,198,1)",
//                'pointBorderColor' => "#fff",
//                'pointHoverBackgroundColor' => "#fff",
//                'pointHoverBorderColor' => "rgba(179,181,198,1)",
//                'data' =>2
//
//
//            ],
                [
                    'label' => "فروش موفق",
                    'backgroundColor' => "rgb(40, 167, 69, 0.2)",
                    'borderColor' => "#208738",
                    'pointBackgroundColor' => "#208738",
                    'pointBorderColor' => "#fff",
                    'pointHoverBackgroundColor' => "#fff",
                    'pointHoverBorderColor' => "rgba(255,99,132,1)",
                    'data' => array_values($factorCharts[Factor::STATUS_COMPLETED])
                ],
                [
                    'label' => "در مراحل تکمیل",
                    'backgroundColor' => "rgb(255, 193, 7, 0.2)",
                    'borderColor' => "#e5ad06",
                    'pointBackgroundColor' => "#e5ad06",
                    'pointBorderColor' => "#fff",
                    'pointHoverBackgroundColor' => "#fff",
                    'pointHoverBorderColor' => "rgba(255,99,132,1)",
                    'data' => array_values($factorCharts[Factor::STATUS_PENDING])
                ],
                [
                    'label' => "فروش نا موفق",
                    'backgroundColor' => "rgba(255,99,132,0.2)",
                    'borderColor' => "rgba(255,99,132,1)",
                    'pointBackgroundColor' => "rgba(255,99,132,1)",
                    'pointBorderColor' => "#fff",
                    'pointHoverBackgroundColor' => "#fff",
                    'pointHoverBorderColor' => "rgba(255,99,132,1)",
                    'data' => array_values($factorCharts[Factor::STATUS_CANCELLED])
                ]
            ]
        ]
    ]);
}
?>
