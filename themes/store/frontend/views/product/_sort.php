<?php
/**
 * @var $searchModel \common\models\product\ProductSearch
 */

$ref = new ReflectionClass($searchModel);

$params = [$ref->getShortName() =>  array_filter($searchModel->getAttributes())];
?>

<div class="productsFilter">
    <img src="assets/img/bars.png">
    <span>مرتب سازی بر اساس:</span>
    <ul>
        <li <?=($searchModel->sort == $searchModel::SORT_EXPENSIVE)?' class="activeFilter" ':''; ?>><a  href="<?=\yii\helpers\Url::current(array_merge($params, [
                'sort' => $searchModel::SORT_EXPENSIVE,
                'page' => 1
            ]))?>" >گران‌ترین</a></li>
        <li <?=($searchModel->sort == $searchModel::SORT_CHEAPEST)?' class="activeFilter" ':''; ?> ><a  href="<?=\yii\helpers\Url::current(array_merge($params, [
                'sort' => $searchModel::SORT_CHEAPEST,
                'page' => 1
            ]))?>" >ارزان‌ترین</a></li>
        <li <?=($searchModel->sort == $searchModel::SORT_BESTSALE)?' class="activeFilter" ':''; ?> ><a href="<?=\yii\helpers\Url::current(array_merge($params, [
                'sort' => $searchModel::SORT_BESTSALE,
                'page' => 1
            ]))?>"><a <?=($searchModel->sort == $searchModel::SORT_BESTSALE)?' class="activeFilter" ':''; ?> href="<?=\yii\helpers\Url::current(array_merge($params, [
                    'sort' => $searchModel::SORT_BESTSALE,
                    'page' => 1
                ]))?>">پرفروش‌ترین‌</a></a></li>
        <li <?=($searchModel->sort == $searchModel::SORT_MOSTVISTED || empty($searchModel->sort) )?' class="activeFilter" ':''; ?> ><a   href="<?=\yii\helpers\Url::current(array_merge($params, [
                'sort' => $searchModel::SORT_MOSTVISTED,
                'page' => 1
            ]))?>" >پربازدیدترین</a></li>
        <li <?=($searchModel->sort == $searchModel::SORT_NEWEST)?' class="activeFilter" ':''; ?> ><a href="<?=\yii\helpers\Url::current(array_merge($params,[
                'sort' => $searchModel::SORT_NEWEST,
                'page' => 1
            ]))?>" >جدیدترین</a></li>
    </ul>
</div>
