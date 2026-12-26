<?php

use yii\widgets\ListView;
use themes\store\components\ActiveForm;


$form = ActiveForm::begin();

?>

<div class="container">
    <main class="main products">
        <div class="breadcrumb"><img src="assets/img/011-house.png"><span>صفحه اصلی</span>/<span class="activeB">دسته بندی محصولات</span></div>

        <div class="mainContent">
            <div class="row">
                <div class="col-lg-3 col-md-5 col-sm-12 sidebars">
                    <?=$this->render('_filter', [
                        'searchModel' => $searchModel,
                        'form' => $form,
                    ])?>
                </div>
                <div class="col-12 productOptions">
                    <div class="row">
                        <div class="col-6 ">
                            <div class="categoryCombo" id="openFilters">
                                <div>
                                    <img src="assets/img/category-2036073.png">
                                    <h6>فیلتر کردن</h6>
                                </div>
                                <i class="fa fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="categoryCombo">
                                <img src="assets/img//Group 26160.png" />
                                <select>
                                    <option>دسته بندی</option>
                                    <option>دسته بندی</option>
                                    <option>دسته بندی</option>
                                    <option>دسته بندی</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9 col-md-7 col-sm-12">
                    <div class="productsFilter">
                        <img src="assets/img/bars.png" />
                        <span>مرتب سازی بر اساس:</span>
                        <ul>
                            <li class="activeFilter">جدیدترین</li>
                            <li>ارزان ترین</li>
                            <li>گران ترین</li>
                            <li>پرفروش ترین</li>
                            <li>پر بازدید ترین</li>
                            <li>محبوب ترین</li>
                        </ul>
                    </div>
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                            <div class="recentView">
                                <div class="offer">17% تخفیف</div>
                                <div class="recentImg">
                                    <img src="assets/img/product.png" />
                                    <div class="recentMeta">
                                        <span><img src="assets/img/Group 26165.png" />افزودن به سبد خرید</span>
                                        <i class="far fa-heart"></i>
                                    </div>
                                </div>
                                <h5>اسم محصول مورد نظر شما</h5>
                                <div class="rates">
                                    <img src="assets/img/Group 26157.png" /><img src="assets/img/Group 26157.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" />
                                </div>
                                <span><b>87,000</b> تومان</span>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                            <div class="recentView">
                                <div class="offer">17% تخفیف</div>
                                <div class="recentImg">
                                    <img src="assets/img/product.png" />
                                    <div class="recentMeta">
                                        <span><img src="assets/img/Group 26165.png" />افزودن به سبد خرید</span>
                                        <i class="far fa-heart"></i>
                                    </div>
                                </div>
                                <h5>اسم محصول مورد نظر شما</h5>
                                <div class="rates">
                                    <img src="assets/img/Group 26157.png" /><img src="assets/img/Group 26157.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" />
                                </div>
                                <span><b>87,000</b> تومان</span>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                            <div class="recentView">
                                <div class="offer">17% تخفیف</div>
                                <div class="recentImg">
                                    <img src="assets/img/product.png" />
                                    <div class="recentMeta">
                                        <span><img src="assets/img/Group 26165.png" />افزودن به سبد خرید</span>
                                        <i class="far fa-heart"></i>
                                    </div>
                                </div>
                                <h5>اسم محصول مورد نظر شما</h5>
                                <div class="rates">
                                    <img src="assets/img/Group 26157.png" /><img src="assets/img/Group 26157.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" />
                                </div>
                                <span><b>87,000</b> تومان</span>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                            <div class="recentView">
                                <div class="offer">17% تخفیف</div>
                                <div class="recentImg">
                                    <img src="assets/img/product.png" />
                                    <div class="recentMeta">
                                        <span><img src="assets/img/Group 26165.png" />افزودن به سبد خرید</span>
                                        <i class="far fa-heart"></i>
                                    </div>
                                </div>
                                <h5>اسم محصول مورد نظر شما</h5>
                                <div class="rates">
                                    <img src="assets/img/Group 26157.png" /><img src="assets/img/Group 26157.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" />
                                </div>
                                <span><b>87,000</b> تومان</span>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                            <div class="recentView">
                                <div class="offer">17% تخفیف</div>
                                <div class="recentImg">
                                    <img src="assets/img/product.png" />
                                    <div class="recentMeta">
                                        <span><img src="assets/img/Group 26165.png" />افزودن به سبد خرید</span>
                                        <i class="far fa-heart"></i>
                                    </div>
                                </div>
                                <h5>اسم محصول مورد نظر شما</h5>
                                <div class="rates">
                                    <img src="assets/img/Group 26157.png" /><img src="assets/img/Group 26157.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" />
                                </div>
                                <span><b>87,000</b> تومان</span>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                            <div class="recentView">
                                <div class="offer">17% تخفیف</div>
                                <div class="recentImg">
                                    <img src="assets/img/product.png" />
                                    <div class="recentMeta">
                                        <span><img src="assets/img/Group 26165.png" />افزودن به سبد خرید</span>
                                        <i class="far fa-heart"></i>
                                    </div>
                                </div>
                                <h5>اسم محصول مورد نظر شما</h5>
                                <div class="rates">
                                    <img src="assets/img/Group 26157.png" /><img src="assets/img/Group 26157.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" />
                                </div>
                                <span><b>87,000</b> تومان</span>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                            <div class="recentView">
                                <div class="offer">17% تخفیف</div>
                                <div class="recentImg">
                                    <img src="assets/img/product.png" />
                                    <div class="recentMeta">
                                        <span><img src="assets/img/Group 26165.png" />افزودن به سبد خرید</span>
                                        <i class="far fa-heart"></i>
                                    </div>
                                </div>
                                <h5>اسم محصول مورد نظر شما</h5>
                                <div class="rates">
                                    <img src="assets/img/Group 26157.png" /><img src="assets/img/Group 26157.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" />
                                </div>
                                <span><b>87,000</b> تومان</span>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                            <div class="recentView">
                                <div class="offer">17% تخفیف</div>
                                <div class="recentImg">
                                    <img src="assets/img/product.png" />
                                    <div class="recentMeta">
                                        <span><img src="assets/img/Group 26165.png" />افزودن به سبد خرید</span>
                                        <i class="far fa-heart"></i>
                                    </div>
                                </div>
                                <h5>اسم محصول مورد نظر شما</h5>
                                <div class="rates">
                                    <img src="assets/img/Group 26157.png" /><img src="assets/img/Group 26157.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" />
                                </div>
                                <span><b>87,000</b> تومان</span>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                            <div class="recentView">
                                <div class="offer">17% تخفیف</div>
                                <div class="recentImg">
                                    <img src="assets/img/product.png" />
                                    <div class="recentMeta">
                                        <span><img src="assets/img/Group 26165.png" />افزودن به سبد خرید</span>
                                        <i class="far fa-heart"></i>
                                    </div>
                                </div>
                                <h5>اسم محصول مورد نظر شما</h5>
                                <div class="rates">
                                    <img src="assets/img/Group 26157.png" /><img src="assets/img/Group 26157.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" /><img src="assets/img/1828961.png" />
                                </div>
                                <span><b>87,000</b> تومان</span>
                            </div>
                        </div>
                    </div>
                    <div class="productsPager text-center">
                        <a href="#" class="activePage">1</a>
                        <a href="#">2</a>
                        <a href="#">3</a>
                        <a href="#">4</a>
                        <a href="#"><i class="fa fa-long-arrow-alt-left"></i></a>
                    </div>
                </div>


            </div>
        </div>
    </main>
</div>
<?php ActiveForm::end();?>


<div class="col-12 productOptions">
    <div class="listing default">
        <div class="listing-header default">
            <?=$this->render('_sort', [
                'searchModel' => $searchModel
            ])?>
        </div>
        <div class="tab-content default text-center">
            <div class="tab-pane active" id="related" role="tabpanel" aria-expanded="true">
                <div class="container no-padding-right">
                    <?php
                    echo ListView::widget([
                        'dataProvider' => $dataProvider,
                        'itemView' => '_item',
                        'itemOptions' => ['tag'=>'div', 'class'=>'col-lg-4 col-md-6 col-sm-6 col-6'],
                        'pager'=>[
                            'hideOnSinglePage'=>true,
                            'options' => [
                                'class' => 'pager-items',
                                'id' => 'pager-container',
                            ],
                        ],
                        //{summary}\n
                        'layout' => "<div class='row listing-items'>{items}</div>\n<div class='pager default text-center'>{pager}</div>",

//                                            'layout' => "\n{items}\n",
                        'options' => [
//                                                'tag'=>'ul',
//                                                'class'=>'row listing-items'
                        ]
                    ]); ?>
                </div>
            </div>
            <div class="tab-pane" id="most-view" role="tabpanel" aria-expanded="false">

            </div>
            <div class="tab-pane" id="new" role="tabpanel" aria-expanded="false">

            </div>
            <div class="tab-pane" id="most-seller" role="tabpanel" aria-expanded="false">

            </div>
            <div class="tab-pane" id="down-price" role="tabpanel" aria-expanded="false">

            </div>
            <div class="tab-pane" id="top-price" role="tabpanel" aria-expanded="false">

            </div>
        </div>

    </div>
</div>
