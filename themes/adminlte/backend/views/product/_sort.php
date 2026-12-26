<?php
/**
 * @var $searchModel \common\models\product\ProductSearch
 */

$ref = new ReflectionClass($searchModel);

$params = [$ref->getShortName() =>  array_filter($searchModel->getAttributes())];
?>
<ul class="listing-sort nav nav-tabs justify-content-center" role="tablist"
    data-label="مرتب‌سازی بر اساس :">
    <li>
        <a <?=($searchModel->sort == $searchModel::SORT_MOSTVISTED || empty($searchModel->sort) )?' class="active" ':''; ?>   href="<?=\yii\helpers\Url::current(array_merge($params, [
                'sort' => $searchModel::SORT_MOSTVISTED,
                'page' => 1
            ]))?>" role="tab"
           aria-expanded="false">پربازدیدترین</a>
    </li>
    <li>
        <a <?=($searchModel->sort == $searchModel::SORT_NEWEST)?' class="active" ':''; ?>  href="<?=\yii\helpers\Url::current(array_merge($params,[
            'sort' => $searchModel::SORT_NEWEST,
            'page' => 1
        ]))?>" role="tab" aria-expanded="true">جدیدترین</a>
    </li>
    <li>
        <a <?=($searchModel->sort == $searchModel::SORT_BESTSALE)?' class="active" ':''; ?> href="<?=\yii\helpers\Url::current(array_merge($params, [
            'sort' => $searchModel::SORT_BESTSALE,
            'page' => 1
        ]))?>" role="tab"
                                                                                            aria-expanded="false">پرفروش‌ترین‌</a>
    </li>
    <li>
        <a <?=($searchModel->sort == $searchModel::SORT_CHEAPEST)?' class="active" ':''; ?>  href="<?=\yii\helpers\Url::current(array_merge($params, [
            'sort' => $searchModel::SORT_CHEAPEST,
            'page' => 1
        ]))?>" role="tab"
           aria-expanded="false">ارزان‌ترین</a>
    </li>
    <li>
        <a <?=($searchModel->sort == $searchModel::SORT_EXPENSIVE)?' class="active" ':''; ?>  href="<?=\yii\helpers\Url::current(array_merge($params, [
            'sort' => $searchModel::SORT_EXPENSIVE,
            'page' => 1
        ]))?>" role="tab"
           aria-expanded="false">گران‌ترین</a>
    </li>
</ul>