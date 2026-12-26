<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\property\PropertyCategory */

$this->title = Yii::t('app', 'Create Property Category');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Property Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="property-category-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
