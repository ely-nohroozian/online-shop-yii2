<?php
/**
 * @var Address[] $addresses
 */

use common\models\buy\Address;


if (!empty($addresses)) {
    $selectedAddress = empty($delivery) ? 0 : $delivery->address_id;
    foreach ($addresses as $i => $address) {
        $city = $address->city;
        ?>
        <div class="addressSection">
            <div class="address <?=(($i==0)?"addressActive":"")?>">
                <div class="addressCheck">
                    <i class="fa fa-check"></i>
                </div>
                <div class="addressContent">
                    <input <?=(($i==0)?"checked=checked":"")?> style="display: none" type="radio" id="<?= $address->id ?>" value="<?= $address->id ?>"  name="address" <?= ($selectedAddress == $address->id) ? " selected=selected " : " "; ?>>
                    <h5><?= $address->title ?> <?= $city->province->name ?>/<?= $city->name ?></h5>
                    <h6> <?= $address->receiver ?> : <?= $address->address ?> <?= $address->phone?"(".$address->phone.")":"" ?></h6>
                </div>
            </div>
        </div>

    <?php }

}


?>
<?=$this->render('__selectorjs')?>

