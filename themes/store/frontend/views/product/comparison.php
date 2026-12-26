<?php
/**
 * @var $comparison \common\components\shop\ProductComparison
 */
$result = $comparison->comparison();
$productsIds = $comparison->getProductsIdList();
$titles = array_keys($result);
echo "<table>";
echo "<tr>";
echo "<th> </th>";
foreach ($productsIds as $prID){
    echo "<th>".$comparison->getProduct($prID)['name']."</th>";
}
echo "</tr>";
foreach ($comparison->comparison() as $title => $values ){
    echo "<tr>";
    echo "<td width='200'>$title</td>";
    foreach ($values as $product_id => $propVal){
        echo "<td  width='200'>".implode(", ", $result[$title][$product_id])."</td>";
    }
    echo "</tr>";
}
echo "</table>";
