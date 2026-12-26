<?php

use yii\helpers\Url;

?>
<div>
    <div class="error-content-confirm" >
        <div class="card error-content-content">
            <div class="error-content-header">
                <div class="icon-box danger">
                    <i class="fas fa-times"></i>
                </div>
                <h4 class="error-content-title w-100">خطا !</h4>
            </div>
            <div class="error-content-body">
                <p class="text-center">
                    خطا در عملیات پرداخت ؛ لطفا مجددا سعی کنید
                    <br>
                    در صورت کسر موجودی بعد از 72 ساعت مبلغ کسر شده به حساب شما باز خواهد گشت
                </p>
            </div>
            <div class="error-content-footer">
                <a href="<?=Url::to(['factor/index'])?>" class="btn btn-danger btn-block" data-dismiss="modal">بازگشت به سفارشات</a>
            </div>
        </div>
    </div>
</div>

<style>

    .error-content-confirm {
        width: 40%;
        position: relative;
        margin: auto;
        margin-top: 70px;
    }

    .error-content-confirm .error-content-content {
        padding: 20px;
        border-radius: 5px;
        border: none;
    }
    .error-content-confirm .error-content-header {
        border-bottom: none;
        position: relative;
    }
    .error-content-confirm h4 {
        text-align: center;
        font-size: 26px;
        margin: 30px 0 15px;
    }
    .error-content-confirm .form-control, .error-content-confirm .btn {
        min-height: 40px;
        border-radius: 3px;
    }
    .error-content-confirm .close {
        position: absolute;
        top: -5px;
        right: -5px;
    }
    .error-content-confirm .error-content-footer {
        border: none;
        text-align: center;
        border-radius: 5px;
        font-size: 13px;
    }
    .error-content-confirm .icon-box {
        color: #fff;
        position: absolute;
        margin: 0 auto;
        left: 0;
        right: 0;
        top: -70px;
        width: 95px;
        height: 95px;
        border-radius: 50%;
        z-index: 9;
        padding: 15px;
        text-align: center;
        box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.1);
    }
    .icon-box.danger{
        background: #ef513a;
    }
    .icon-box.success{
        background: #ef513a;
    }
    .error-content-confirm .icon-box i {
        font-size: 56px;
        position: relative;
        top: 4px;
    }
    .error-content-confirm.error-content-dialog {
        margin-top: 80px;
    }
    .error-content-confirm .btn {
        color: #fff;
        border-radius: 4px;
        background: #ef513a;
        text-decoration: none;
        transition: all 0.4s;
        line-height: normal;
        border: none;
    }
    .error-content-confirm .btn:hover, .error-content-confirm .btn:focus {
        background: #da2c12;
        outline: none;
    }
    .trigger-btn {
        display: inline-block;
        margin: 100px auto;
    }
</style>