<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\score\ScoreItems */

$this->title = 'Create Score Items';
$this->params['breadcrumbs'][] = ['label' => 'Score Items', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="score-items-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
