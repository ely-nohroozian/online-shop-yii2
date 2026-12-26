<?php

namespace common\components;

use Yii;

class ReturnStatus
{
    const SUCCESS = 1;
    const ENTER_CODE = 3;


    const FAILED = -1;
    const NOT_LOGIN = -2;
    const NOT_FOUND = -3;


    const ERROR_NOT_SAVED = -9;

    const FAILED_UPLOAD = -4;
    const REQUIRED_PARAMETRES = -5;
    const INVALID_HEADERS = -6;
    const DUPLICATE_USER = -7;

    const INVALID_MOBILE_FORMAT = -10;
    const WRONG_USERNAME_PASSWORD = -11;
    const WRONG_CODE = -12;
    const USER_NOT_FOUND = -13;
    const INCOMPLETE_PROFILE = -14;
    const INVALID_TYPE = -15;
    const INVALID_DATA = -16;
    const INSUFIFICIENT_BALANCE = -17;
    const EQUAL_MOBILE = -18;
    const ACCESS_DENIED = -19;
    const WRONG_FINANCIAL_ID = -20;
    const LARGE_FILE = -21;
    const INVALID_EXTENSION = -22;
    const INVALID_MIME_TYPE = -23;
    const REQUESTED_BEFORE = -24;
    const ACCESS_LEVEL_LIMITATION = -25;
    const GIFT_CARD_USED = -26;
    const GIFT_CARD_EXPIRED = -27;
    const INVALID_EXCHANGE_ID = -28;

    const TOKEN_DEVICE_ID_DIFFERENT = -29;
    const TOKEN_USER_FAILED = -30;
    const JWTTOKEN_NOTSET = -31;
    const NOT_AUTHORIZED = -32;
    const EMPTY_BASCKET = -33;
    const DONE_BEFORE = -34;


    const SMS_NOT_SENT = -34;
    const SMS_VERIFY_TIMEOUT = -35;
    const PRODUCT_NOT_FOUND = -36;
    const INVALID_OFF_CODE = -37;

    const INVALID_REFER_CODE = -38;

    const NULL_ANSWER = 0;


    public static function success($data = [], $message = null)
    {
        return [
            'status' => true,
            'message' => $message,
            'data' => $data,
        ];
    }

    public static function failed($code, $message = null)
    {
        return [
            'status' => false,
            'message' => $message,
            'data' => ['code' => $code, 'description' => self::getStatusMessage($code)]
        ];

    }

    public static function getStatusMessage($code)
    {
        $codeMessage = [
            self::ENTER_CODE => "کد ورود را وارد نمایید",
            self::ENTER_CODE => "کد ورود را وارد نمایید",
            self::EMPTY_BASCKET => "کد پیامک قبلا ارسال شده ؛ لطفا منتطر بمانید ",
            self::EMPTY_BASCKET => "سبد خالی است",
            self::NOT_LOGIN => 'لطفا وارد شوید',
            self::NOT_FOUND => "درخواست شما یافت نشد",
            self::ERROR_NOT_SAVED => 'خطا در خیره سازی اطلاعات',
            self::REQUIRED_PARAMETRES => "پارامتر های ورودی اجباری است",
            self::INVALID_HEADERS => "هدر نامعتبر است",
            self::DUPLICATE_USER => 'کاربر تکراری است',
            self::INVALID_MOBILE_FORMAT => 'فرمت شماره همراه نامعتبر است',
            self::WRONG_USERNAME_PASSWORD => 'نام کاربری یا رمز عبور اشتباه می باشد',
            self::WRONG_CODE => "کد وارد شده اشتباه است",
            self::USER_NOT_FOUND => 'کاربر یافت نشد',
            self::INCOMPLETE_PROFILE => "پروفایل کاربری تکمیل نیست ",
            self::INVALID_TYPE => "نوع نامعتبر است",
            self::SMS_VERIFY_TIMEOUT => "کد پیامک قبلا ارسال شده ؛ لطفا منتطر بمانید ",
            self::INVALID_DATA => '',
            self::INSUFIFICIENT_BALANCE => '',
            self::EQUAL_MOBILE => '',
            self::ACCESS_DENIED => '',
            self::WRONG_FINANCIAL_ID => '',
            self::LARGE_FILE => '',
            self::INVALID_EXTENSION => '',
            self::INVALID_MIME_TYPE => '',
            self::REQUESTED_BEFORE => '',
            self::ACCESS_LEVEL_LIMITATION => '',
            self::GIFT_CARD_USED => '',
            self::GIFT_CARD_EXPIRED => '',
            self::INVALID_EXCHANGE_ID => '',
            self::TOKEN_DEVICE_ID_DIFFERENT => '',
            self::TOKEN_USER_FAILED => '',
            self::JWTTOKEN_NOTSET => '',
            self::NOT_AUTHORIZED => '',
            self::INVALID_OFF_CODE => 'کد تخفیف معتبر نیست',
            self::INVALID_REFER_CODE => 'کد معرف اشتباه است',


        ];
        return $codeMessage[$code] ?? "";

    }
}