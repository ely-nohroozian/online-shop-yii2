<?php
use \yii\helpers\Url;
?>
<a class="btn btn-block btn-secondary text-white" target="_blank" href="<?=Url::to(['address/index', 'AddressSearch' => ['user_id' => $model->id]])?>">آدرس ها</a>
<a class="btn btn-block btn-secondary text-white" target="_blank" href="<?=Url::to(['factor/index', 'FactorSearch' => ['user_id' => $model->id]])?>">سفارشات</a>
<a class="btn btn-block btn-secondary text-white" target="_blank" href="<?=Url::to(['product-requested/index', 'ProductRequestedSearch' => ['user_id' => $model->id]])?>">محصولات درخواستی</a>
<a class="btn btn-block btn-secondary text-white" target="_blank" href="<?=Url::to(['bookmark/index', 'ProductBookmarkSearch' => ['user_id' => $model->id]])?>">علاقمندی ها</a>
<a class="btn btn-block btn-secondary text-white" target="_blank" href="<?=Url::to(['ticket/index', 'TicketSearch' => ['user_id' => $model->id]])?>">تیکت ها</a>