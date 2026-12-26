<?php

use themes\store\components\ActiveForm;
use yii\widgets\ListView;

$form = ActiveForm::begin();

?>
    <div class="container-fluid">
        <div class="main products">
            <div class="breadcrumb"><img src="assets/img/011-house.png"/><span>صفحه اصلی</span>/<span class="activeB">دسته بندی محصولات</span>
            </div>
            <div class="mainContent">
                <div class="row">
                    <div class="col-lg-3 col-md-5 col-sm-12 sidebars">
                        <?= $this->render('_filter', [
                            'searchModel' => $searchModel,
                            'form' => $form,
                        ]) ?>
                    </div>
                    <div class="col-12 productOptions">
                        <div class="row">
                            <div class="col-12 ">
                                <div class="categoryCombo" id="openFilters">
                                    <div >
                                        <img src="assets/img/category-2036073.png">
                                        <h6>فیلتر کردن</h6>
                                    </div>
                                    <i class="fa fa-chevron-down"></i>
                                </div>
                            </div>
                            <?php
                            /*
                            <div class="col-6">
                                <div class="categoryCombo">
                                    <img src="assets/img//Group 26160.png" />
                                    <?=$this->render('_category');?>
                                </div>
                            </div>
                            *
                             *
                             */
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-7 col-sm-12">

                        <?php
                        if ($dataProvider->totalCount == 0) {
                            ?>
                            <div class="d-flex flex-column justify-content-center">
                                <div class="text-center mt-5"><img src="assets/img/not-found.png"></div>
                                <div><p class="text-center " style="color:#888686">موردی یافت نشد ... </p></div>
                            </div>
                            <?php
                        } else {
                            echo $this->render('_sort', [
                                'searchModel' => $searchModel
                            ]) ;

                            echo ListView::widget([
                                'dataProvider' => $dataProvider,
                                'itemView' => '_item',
                                'itemOptions' => ['tag' => 'div', 'class' => 'col-lg-3 col-md-6 col-sm-6 col-6'],
                                'pager' => [
                                    'prevPageLabel' => '<i class="fa fa-long-arrow-alt-right"></i>',
                                    'nextPageLabel' => '<i class="fa fa-long-arrow-alt-left"></i>',
                                    'hideOnSinglePage' => true,
                                    'options' => [
                                        'class' => 'productsPager text-center',
                                        'id' => 'pager-container',
                                    ],
                                ],
                                //{summary}\n
                                'layout' => "<div class='row listing-items'>{items}</div>\n<div class=''>{pager}</div>",

//                                            'layout' => "\n{items}\n",
                                'options' => [
//                                                'tag'=>'ul',
//                                                'class'=>'row listing-items'
                                ]
                            ]);
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php ActiveForm::end(); ?>

<?php
$js = <<<JS
 $(document).ready(function () {

            $("#openMenu").click(function () {
                $(".mobileHeaderList").fadeIn();
            });
            $("#closeMenu").click(function () {
                $(".mobileHeaderList").fadeOut();
            });

            $(".toggleDpDown").click(function () {
                if ($(".toggleDpDown span").attr("class") == "fa fa-chevron-down") {
                    var id = $(this).data('id');
                    $(".toggleDpDown span").attr("class", "fa fa-chevron-up");
                    $(".mobileHeaderList ul li ul[data-id='" + id + "']").show();
                }
                else {
                    var id = $(this).data('id');
                    $(".toggleDpDown span").attr("class", "fa fa-chevron-down");
                    $(".mobileHeaderList ul li ul[data-id='" + id + "']").hide();
                }
            });


            $(".SideBarTitle i").click(function () {
                if ($(this).attr("class") == "fa fa-chevron-up") {
                    var id = $(this).data('id');
                    $(this).attr("class", "fa fa-chevron-down");
                    $(".sidebarBody[data-id='" + id + "']").hide();
                }
                else {
                    var id = $(this).data('id');
                    $(this).attr("class", "fa fa-chevron-up");
                    $(".sidebarBody[data-id='" + id + "']").show();
                }
            });

            $("#openFilters").click(function () {
                $(".sidebars").show();
            });
            
            $(".filterAcc").click(function () {
                $(".sidebars").hide();
            });
        });
JS;

$this->registerJs($js);