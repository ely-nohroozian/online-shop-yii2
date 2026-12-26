# Online shop with Yii2

An online shop for selling products, built with PHP and the Yii2 framework. It has a shop for customers, an admin panel and a REST API for a mobile app. The user interface is in Persian.

I worked on it as part of a small team. This is a cleaned copy: the client's name, images, data and keys are not in it.

## What it can do

- Products with categories, properties, variants, filters, questions and comments
- Cart, orders, delivery and online payment (Zarinpal and Zibal)
- Coupons, discounts, wholesale prices and product packages
- User accounts with SMS login, wallet, score points, bookmarks and support tickets
- Admin panel for products, orders, users, banners, sliders and content
- REST API with JWT login

## Folders

| Folder | Content |
| --- | --- |
| `frontend` | Controllers of the shop |
| `backend` | Controllers of the admin panel |
| `api/v1` | REST API |
| `common` | Models and shared components (cart, coupons, payment, SMS, ...) |
| `console` | Database migrations and console commands |
| `themes` | Views of the shop (`store`) and of the admin panel (`adminlte`) |

## Setup

1. `composer install`
2. `php init` and choose the environment
3. Set the database in `common/config/main-local.php`
4. `php yii migrate`
5. Set the environment variables you need: `JWT_SECRET`, `COOKIE_KEY`, `ZARINPAL_MERCHANT_ID`, `SMS_USERNAME`, `SMS_PASSWORD`, `MAP_API_KEY`, `CHORTKE_TOKEN`, `POSTBAR_USERNAME`, `POSTBAR_PASSWORD`, `INSTAGRAM_USERNAME`, `INSTAGRAM_PASSWORD`, `WOOCOMMERCE_KEY`, `WOOCOMMERCE_SECRET`

The CSS, JavaScript and images of the themes are not included, so the pages have no styling. The project was written for PHP 7 and Yii 2.0.
