<?php
$assign = $model->productPropertyAssigns;
$productProperty = [];
if (!empty($assign)) {

    foreach ($assign as $porperty) {
        $parent = $porperty->propertyName->parent;
        if(empty($parent)){
            $parentTitle = "عمومی";
        }else{
            $parentTitle = $parent->name;
        }
        $productProperty[$parentTitle][$porperty->propertyName->name][] = $porperty->propertyValue->value;
    }
}

foreach ($productProperty as $parentTitle => $assignedProperty){
    echo $this->render('property_sub', compact('parentTitle', 'assignedProperty'));
}

?>
