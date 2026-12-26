<?php

use common\components\shop\BascketComponent;
use common\models\buy\Factor;
use common\settings\Shop as ShopSetting;
use \common\components\FileManager;

/**
 * @var  $model Factor
 */
?>
<!DOCTYPE html>
<html dir="rtl" lang="fa-IR">
<head>
    <title>invoice(<?=$model->id?>>)</title>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1.0, user-scalable=no">
    <meta name="fontiran.com:license" content="62ATP3">

    <style type="text/css">
        pre.xdebug-var-dump {
            direction: ltr;
            text-align: left;
            font-family: monospace;
        }

        @page {
            size: auto;
            margin: 0;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }
        }

        @media print {
            html, body {
                height: 99%;
                page-break-after: avoid;
                page-break-before: avoid;
            }
        }

        * {
            box-sizing: border-box;
        }

        html, body, div, span, object, iframe,
        h1, h2, h3, h4, h5, h6, p, blockquote, pre,
        abbr, address, cite, code, del, dfn, em,
        img, ins, kbd, q, samp, small, strong, sub,
        sup, var, b, i, dl, dt, dd, ol, ul, li,
        fieldset, form, label, legend, table, caption,
        tbody, tfoot, thead, tr, th, td, article,
        aside, canvas, details, figcaption, figure,
        footer, header, hgroup, menu, nav, section,
        summary, time, mark, audio, video {
            margin: 0;
            padding: 0;
            border: 0;
            outline: 0;
            font-size: 100%;
            vertical-align: baseline;
            background: transparent;
        }

        body {
            line-height: 34px;
            color: #000;
            font-size: 16px;
            font-family: Tahoma, Arial, sans-serif;
        }

        article, aside, details, figcaption, figure,
        footer, header, hgroup, menu, nav, section {
            display: block;
        }

        a {
            color: #000;
            margin: 0;
            padding: 0;
            font-size: 100%;
            vertical-align: baseline;
            background: transparent;
            text-decoration: none;
        }

        ul {
            list-style: none;
        }

        ins {
            text-decoration: none;
            display: block;
        }

        del {
            text-decoration: line-through;
            display: block;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        table {
            border-collapse: collapse;
            border-spacing: 0;
            width: 100%;
            max-width: 100%;
        }

        table th, table td {
            vertical-align: middle;
            padding: 10px;
        }

        table.table-fixed {
            table-layout: fixed;
        }

        .button {
            background: #FF6348;
            color: #FFF;
            text-align: center;
            border-radius: 2px;
            line-height: 46px;
            cursor: pointer;
            padding: 0 15px;
            display: inline-block;
        }

        @media (max-width: 576px) {
            .table-responsive thead {
                display: none;
            }

            .table-responsive td {
                width: 100%;
                display: block;
            }
        }

        .table-bordered {
            border: 1px solid #000;
        }

        @media (min-width: 576px) {
            .table-bordered th, .table-bordered td {
                border: 1px solid #000;
            }
        }

        @media (max-width: 576px) {
            .table-bordered tbody tr:not(:last-child) td:last-child {
                border-bottom: 1px solid #000;
            }
        }

        @media (max-width: 576px) {
            .total-table tbody tr:not(:last-child) td:last-child {
                display: table-cell;
                width: auto;
            }

            .total-table tbody tr:not(:last-child) th {
                border-bottom: 1px solid #000;
            }
        }

        .clearfix:after {
            content: '';
            display: block;
            clear: both;
        }

        .container {
            position: relative;
            border: 1px solid transparent;
            padding: 10px;
        }

        .component {
            margin: 0 5px;
        }

        .component .title {
            font-weight: bold;
            display: inline-block;
            margin: 0 5px;
        }

        .component .content {
            display: inline-block;
        }

        .barcode > * {
            margin: auto;
        }

        .barcode desc {
            display: none !important;
        }

        @media (min-width: 576px) {
            .products-table td .td-title {
                display: none;
            }
        }

        .products-table img.wp-post-image {
            max-width: 100px;
        }

        .products-table .product-attributes li {
            display: inline-block;
        }

        @media (max-width: 576px) {
            .products-table .row {
                display: none;
            }

            .products-table td {
                min-height: 54px;
                text-align: right;
            }

            .products-table td .td-title {
                font-weight: bold;
                float: left;
                margin-right: 5px;
            }

            .products-table tbody tr.even td {
                background: rgba(72, 72, 72, 0.25);
            }

            .products-table tfoot {
                display: none;
            }

            .rtl .products-table td {
                text-align: left;
            }

            .rtl .products-table td .td-title {
                float: right;
                margin-right: 0;
                margin-left: 5px;
            }
        }

        .profit-wrapper {
            text-align: right;
            margin: 10px 0;
        }

        .profit-wrapper > div {
            display: inline-block;
            padding: 0 10px;
            line-height: 20px;
        }

        .profit-wrapper .profit {
            border-right: 1px solid #000;
        }

        .signature-table td {
            vertical-align: top;
        }

        .signature-table .shop-signature .title,
        .signature-table .signature-customer .title {
            display: block;
            margin-bottom: 10px;
        }

        img.watermark {
            position: absolute;
            top: 50%;
            right: 50%;
            transform: translate(50%, -50%);
            z-index: 999;
        }

        .print {
            text-align: center;
            margin: 10px 0;
        }

        @media print {
            .print {
                display: none;
            }
        }

        .condensed {
            line-height: 20px;
        }

        .condensed table th, .condensed table td {
            padding: 1px;
        }

        .condensed .profit-wrapper {
            margin-top: 0;
            margin-bottom: 0;
        }

        @media (max-width: 576px) {
            td.to-word {
                display: table-cell;
            }
        }

        .rtl {
            text-align: right;
            direction: rtl;
        }

        .rtl .container {
            text-align: right;
            direction: rtl;
        }

        .rtl .profit-wrapper .profit {
            border-left: 1px solid #000;
            border-right: none;
        }

        .invoice .top-line {
            height: 15px;
            background: #000;
        }

        @media (min-width: 576px) {
            .invoice .template-8 .table-bordered th, .invoice .template-8 .table-bordered td {
                border-color: #000;
            }
        }

        .invoice .template-8.container {
            padding: 0 20px 20px 20px;
        }

        .invoice .template-8 .header-table .invoice-title {
            text-align: center;
            font-weight: bold;
            font-size: 200%;
        }

        @media (min-width: 576px) {
            .invoice .template-8 .header-table .print-date {
                text-align: right;
            }
        }

        @media (max-width: 576px) {
            .invoice .template-8 .header-table {
                text-align: center;
            }
        }

        .invoice .template-8 .shop-customer-table {
            border-collapse: unset;
            border: none;
            border-spacing: 5px;
            margin-bottom: 20px;
        }

        .invoice .template-8 .shop-customer-table th {
            background: rgba(72, 72, 72, 0.25);
        }

        .invoice .template-8 .shop-customer-table th span {
            text-align: center;
            white-space: nowrap;
            transform-origin: 50% 50%;
            transform: rotate(-90deg);
            display: inline-block;
        }

        .invoice .template-8 .shop-customer-table .order-id {
            font-size: 150%;
            font-weight: bold;
        }

        .invoice .template-8 .shop-customer-table td.info .component {
            display: inline-block;
        }

        .invoice .template-8 .shop-customer-table td.last {
            text-align: center;
        }

        .invoice .template-8 .shop-customer-table td.last .content .title {
            display: none;
        }

        .invoice .template-8 .shop-customer-table tbody tr:first-child th {
            border-top-left-radius: 12px;
        }

        .invoice .template-8 .shop-customer-table tbody tr:first-child td:last-child {
            border-top-right-radius: 12px;
        }

        .invoice .template-8 .shop-customer-table tbody tr:last-child th {
            border-bottom-left-radius: 12px;
        }

        .invoice .template-8 .shop-customer-table tbody tr:last-child td:last-child {
            border-bottom-right-radius: 12px;
        }

        .invoice .template-8 .products-table th, .invoice .template-8 .products-table td {
            text-align: center;
        }

        .invoice .template-8 td.note-cell {
            vertical-align: top;
        }

        .invoice .template-8 td.note-cell .component, .invoice .template-8 td.note-cell .title {
            margin: 0;
        }

        .invoice .template-8 td.total-cell {
            padding-left: 0;
            padding-right: 0;
        }

        @media (min-width: 576px) {
            .invoice.rtl .template-8 .header-table .print-date {
                text-align: left;
            }
        }

        .invoice.rtl .template-8 .shop-customer-table tbody tr:first-child th {
            border-top-right-radius: 12px;
            border-top-left-radius: 0;
        }

        .invoice.rtl .template-8 .shop-customer-table tbody tr:first-child td:last-child {
            border-top-right-radius: 0;
            border-top-left-radius: 12px;
        }

        .invoice.rtl .template-8 .shop-customer-table tbody tr:last-child th {
            border-bottom-left-radius: 0;
            border-bottom-right-radius: 12px;
        }

        .invoice.rtl .template-8 .shop-customer-table tbody tr:last-child td:last-child {
            border-bottom-right-radius: 0;
            border-bottom-left-radius: 12px;
        }

        .invoice.condensed .template-8 .shop-customer-table {
            margin-bottom: 5px;
        }

        /*# sourceMappingURL=invoice-8.css.map */
        @media (max-width: 576px) {
            .table-bordered tbody tr:not(:last-child) td:last-child {
                border-color: #ffa502 !important;
            }

            .total-table tbody tr:not(:last-child) th {
                border-bottom-color: #ffa502 !important;
            }
        }

        .invoice .table-bordered {
            border-color: #ffa502;
        }

        @media (min-width: 576px) {
            .invoice .table-bordered th, .invoice .table-bordered td {
                border-color: #ffa502;
            }
        }

        @media (max-width: 576px) {
            .invoice .products-table tbody tr.even td {
                background: rgba(255, 165, 2, 0.25) !important;
            }
        }

        .invoice .top-line {
            background: #ffa502;
        }


        *, body, select, input {
            font-family: 'IRANSans', Tahoma, Arial, sans-serif !important;
        }

        .container {
            margin: 20px;
        }

        .container {
            border-color: #ffa502;
        }

    </style>
</head>
<body class="invoice rtl">
<div class="top-line"></div>
<div class="template-8 container">
    <table class="header-table table-responsive table-fixed">
        <tbody>
        <tr>
            <td>
                <?php
                $logo = ShopSetting::getConfig('logo');
                $logoFile = FileManager::getFilePath(current($logo->files), $logo->id);
                $type = pathinfo($logoFile, PATHINFO_EXTENSION);
                $base64 = 'data:image/' . $type . ';base64,' . base64_encode(file_get_contents($logoFile));

                ?>
                <div class="shop-logo"><img  src="<?=$base64?>" style="height: 75px">
                </div>
            </td>
            <td class="invoice-title">فاکتور فروش</td>
            <td class="print-date">
                <div class="component print-date"><span class="content"><span class="title">تاریخ چاپ:</span><span
                                class="inner-content"><?=Yii::$app->jdate->date("Y-m-d h:i")?></span></span></div>
            </td>
        </tr>
        </tbody>
    </table>


    <style>
        .factor-table{ border:1px solid black;border-collapse:collapse; padding: 5px ; margin-top: 10px;}
        .factor-table td , .factor-table th { border:1px solid #333; }
        .factor-table .component{display: inline-block; margin-left: 10px}
        td .td-title {
            display: none;
        }

        .note-cell { width: 40%}


    </style>
    <table class="factor-table">
        <tbody>
        <tr>
            <th>
                <span>فروشنده</span>
            </th>
            <td class="info">
                <div class="component title"><span class="content"><span class="title">عنوان:</span><span
                                class="inner-content"><?=ShopSetting::getConfig('site_name')?></span></span></div>
                <div class="component address"><span class="content"><span class="title">آدرس:</span><span
                                class="inner-content"><?=ShopSetting::getConfig('address')?></span></span></div>
            </td>
            <td class="last">
                <?php
                $website = ShopSetting::getConfig('website');
                if(!empty($website)){
                ?>
                    <div class="component url"><span class="content"><span class="title">وب‌سایت:</span><span class="inner-content"><?=$website?></span></span></div>
                <?php
                }
                $email = ShopSetting::getConfig('email');
                if(!empty($email)){
                ?>
                    <div class="component email"><span class="content"><span class="title">ایمیل:</span><span class="inner-content"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="05666a6b7164667145666463607564666e2b766d6a75"><?=$email?></a></span></span>
                <?php
                }
                $phone = ShopSetting::getConfig('phone');
                if(!empty($phone)){
                ?>
                    <div class="component email"><span class="content"><span class="title">تلفن:</span><span class="inner-content"><a ><?=$phone?></a></span></span>
                <?php
                }
                ?>
            </td>
        </tr>
        <tr>
            <th>
                <span>خریدار</span>
            </th>
            <?php
            $user = $model->user;
            $delivery = $model->delivery;
            $addressModel = null;
            if(!empty($delivery)){
                $addressModel = $delivery->address;
            }
            if(empty($addressModel)){
                $address = $postalcode = $phone = "";
            }else{
                $address = $addressModel->address;
                $postalcode = $addressModel->postalcode;
                $phone = $addressModel->phone;
            }
            ?>
            <td class="info">
                <div class="component full-name"><span class="content"><span class="title">نام کامل:</span><span
                                class="inner-content"><?=$user->name?></span></span></div>

                <div class="component recipient"><span class="content"><span class="title">گیرنده:</span><span
                                class="inner-content"><?=$address?></span></span>
                </div>
                <?php
                if(!empty($postalcode)){
                    ?>
                    <div class="component postcode"><span class="content"><span class="title">کدپستی:</span><span class="inner-content"><?=$postalcode?></span></span></div>
                    <?php
                }
                ?>
                <?php
                if(!empty($phone)){
                    ?>
                    <div class="component postcode"><span class="content"><span class="title">تلفن:</span><span class="inner-content"><?=$phone?></span></span></div>
                    <?php
                }
                ?>
                <div class="component order-date"><span class="content"><span class="title">تاریخ سفارش:</span><span
                                class="inner-content"><?=Yii::$app->jdate->date("Y-m-d h:i", $model->created_at)?></span></span></div>
                <div class="component shipping-method"><span class="content"><span
                                class="title">روش حمل و نقل:</span><span class="inner-content">ارسال در شهر تهران</span></span>
                </div>
            </td>
            <td class="last">
                <div class="component order-id"><span class="content"><span class="title">شناسه سفارش:</span><span
                                class="inner-content"><?=$model->id?></span></span></div>
            </td>
        </tr>
        </tbody>
    </table>
    <div>
        <table class="factor-table">
            <thead>
            <tr>
                <th class="row">ردیف</th>
                <th class="id">شناسه</th>
                <th class="product">محصول</th>
                <th class="price">قیمت</th>
                <th class="discount-amount">مبلغ تخفیف</th>
                <th class="quantity">تعداد</th>
                <th class="total-amount">مبلغ کل</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $carts = $model->carts;
            $total = ['discount' => 0, 'count' => 0, 'total_price' => 0];
            foreach ($model->carts as $key => $cart){
                $product = $cart->product;
                $totalPrice = ($cart->count ) * (  $cart->price - (int) $cart->discounted_price);
                $discount = (int) $cart->discounted_price;
                ?>
                <tr class="<?=($key%2 == 1)?"odd":"even"?>">
                    <td class="row"><span><?=$key?></span></td>
                    <td class="id"><span class="td-title">شناسه</span><?=$product->id?></td>
                    <td class="product"><span class="td-title">محصول</span><a
                                href=""
                                target="_blank"><?=$product->name?>
                            <ul class="product-attributes"></ul>
                        </a></td>
                    <td class="price"><span class="td-title">قیمت</span><span class="woocommerce-Price-amount amount"><bdi><?=number_format($cart->price)?>&nbsp;<span
                                        class="woocommerce-Price-currencySymbol">تومان</span></bdi></span></td>
                    <td class="discount-amount"><span class="td-title">مبلغ تخفیف</span><span
                                class="woocommerce-Price-amount amount"><bdi><?=number_format((int) $cart->discounted_price)?>&nbsp;<span
                                        class="woocommerce-Price-currencySymbol">تومان</span></bdi></span></td>
                    <td class="quantity"><span class="td-title">تعداد</span><?=$cart->count?></td>
                    <td class="total-amount"><span class="td-title">مبلغ کل</span><span
                                class="woocommerce-Price-amount amount"><bdi><?=number_format( ($cart->count ) * (  $cart->price - (int) $cart->discounted_price))?>&nbsp;<span
                                        class="woocommerce-Price-currencySymbol">تومان</span></bdi></span></td>
                </tr>
                <?php
                $total['discount'] +=   $cart->discounted_price;

                $total['count'] += $cart->count ;
                $total['total_price'] += ($cart->count ) * (  $cart->price - (int) $cart->discounted_price) ;
            }
            ?>

            </tbody>
            <tfoot>
            <tr>
                <th class="total" colspan="4">کل</th>
                <td class="discount-amount"><span class="woocommerce-Price-amount amount"><bdi><?=number_format( $total['discount'])?>&nbsp;<span
                                    class="woocommerce-Price-currencySymbol">تومان</span></bdi></span></td>
                <td class="quantity"><?= $total['count']?></td>
                <td class="total-amount"><span class="woocommerce-Price-amount amount"><bdi><?=number_format($total['total_price'])?><span
                                    class="woocommerce-Price-currencySymbol">تومان</span></bdi></span></td>
            </tr>
            </tfoot>
        </table>
        <div class="profit-wrapper">
            <div class="total-items"><span class="title">تعداد کل:</span><span class="content"><?=$total['count']?></span></div>
        </div>
        <table class="">
            <tbody>
            <tr>
                <td class="note-cell">
                </td>
                <td class="total-cell">
                    <table class="factor-table">
                        <tbody>
                        <tr>
                            <th class="total">مبلغ کل</th>
                            <td class="total"><span class="woocommerce-Price-amount amount"><bdi><?=number_format($total['total_price'])?>&nbsp;<span
                                                class="woocommerce-Price-currencySymbol">تومان</span></bdi></span></td>
                        </tr>
                        <tr>
                            <th class="shipping">مبلغ حمل و نقل</th>
                            <td class="shipping"><span class="woocommerce-Price-amount amount"><bdi><?php
                                        $shippingCost =  (int) $model->delivery_price;
                                        echo number_format($shippingCost);
                                        ?>&nbsp;<span
                                                class="woocommerce-Price-currencySymbol">تومان</span></bdi></span>&nbsp</td>
                        </tr>
                        <tr>
                            <th class="total">مبلغ تخفیف</th>
                            <td class="total"><span class="woocommerce-Price-amount amount"><bdi><?=number_format((int) $model->discounted_price)?>&nbsp;<span
                                                class="woocommerce-Price-currencySymbol">تومان</span></bdi></span></td>
                        </tr>
                        <tr>
                            <th class="final">مبلغ نهایی</th>
                            <td class="final"><span class="woocommerce-Price-amount amount"><bdi><?=number_format($total['total_price'] + $shippingCost - $model->discounted_price)?>&nbsp;<span
                                                class="woocommerce-Price-currencySymbol">تومان</span></bdi></span></td>
                        </tr>
                        </tr></tbody>
                    </table>
                    
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<!--<div class="print">-->
<!--    <a href="#" class="button" onclick="print()">چاپ این برگه</a>-->
<!--</div>-->
<p style="page-break-before: always;"></p>
</body>
</html>

