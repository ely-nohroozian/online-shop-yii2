

<div class="container-fluid efBg">
    <div class="container">
        <div class="sections">
            <h1 class="sectionTitle">ارتباط با کارشناسان</h1>
            <span style="width: 20px; height: 20px;border: 5px solid #049566; border-radius: 100%;display: block; margin: 0 auto;margin-bottom: 10px;margin-top: -20px;"></span>
            <h2 class="sectionsubTitle">شما میتوانید با تکمیل فرم زیر با کارشناسان ما بصورت 24 ساعته در ارتباط باشید و تمامی سوالات خود را با ما در میان بگذارید</h2>
            <div class="row">
                <?php /*
                <div class=" col-lg-6 col-md-6 col-sm-12">
                    <div class="questions">

                            <h5>تماس با کارشناس</h5>
                            <a href="tel:09120000000" class="btn btn-success btn-block"><i class="fa fa-phone" aria-hidden="true"></i> 09120000000</a>

                    </div>
                </div>
 */ ?>
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <?php
                    \themes\store\components\ActiveForm::begin();
                    ?>
                    <div class="contactUs">
                        <h5>سوال خودتان را مطرح کنید</h5>
                        <input type="text" name="name" placeholder="نام و نام خانوادگی" />
                        <input type="text" name="mobile" placeholder="شماره موبایل (اختیاری)" />
                        <textarea name="body" placeholder="سوال خودتان را بنویسید"></textarea>
                        <input type="submit" value="ارسال پیام " />
                    </div>
                    <?php
                    \themes\store\components\ActiveForm::end();
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
