<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use themes\adminlte\template\Html as HtmlTemplate;
use \yii\widgets\ListView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\buy\FactorSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Factors');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="factor-index">
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
    <?php
    if ($dataProvider->totalCount == 0) {
        ?>
        <div class="cart bg-white rounded mt-3">
            <div class="card-body">
                موردی یافت نشد
            </div>
        </div>
        <?php
    } else {
        ?>
        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'itemView' => '_order',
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
    }
    ?>
</div>
