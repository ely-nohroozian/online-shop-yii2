<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;
use \yii\widgets\ListView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\buy\AddressSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Addresses');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="orderItems" >
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
    <?=$this->render('_add');?>

    <?=ListView::widget([
        'dataProvider' => $dataProvider,
        'itemView' => '_address',
        'options' => [
            'tag' => 'div',
            'class' => 'row',
            'id' => 'list-wrapper',
        ],
        'itemOptions' => [
            'tag' => false,
        ],
        'layout' => "{items}\n{pager}",

    ]);
    ?>


</div>
