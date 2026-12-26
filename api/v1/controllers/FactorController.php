<?php

namespace api\v1\controllers;

use common\components\JwtComponent;
use common\components\ReturnStatus;
use common\components\shop\BascketComponent;
use common\components\shop\ProductComponent;
use common\components\Wallet;
use common\models\buy\Address;
use common\models\buy\Cart;
use common\models\buy\Factor;
use common\models\buy\FactorDelivery;
use common\models\product\Product;
use common\models\product\ProductComments;
use yii\data\ActiveDataProvider;
use Yii;

class FactorController extends MainController
{

    protected $loginedActions = ['list', 'pending', 'topay', 'success', 'failed'];


    public function actionList($status = null)
    {
        $page = Yii::$app->request->get('page', 1);
        $page--;

        $perPage = Yii::$app->request->get('perPage');
        $name = Yii::$app->request->get('name', '');

        $factors = Factor::find()
            ->andWhere(['user_id' => \Yii::$app->user->getId()]);
        if ($status !== null) {
            $factors->andWhere(['status' => $status]);
        }

        if (!empty($name)) {
            $factors->joinWith('carts')
                ->innerJoin(Product::tableName(), Product::tableName() . '.id =' . Cart::tableName() . ".product_id")
                ->andWhere(['like', Product::tableName() . '.name', $name]);
        }
        $factors = $factors->orderBy('id desc');


        $items = new ActiveDataProvider([
            'query' => $factors
                ->limit($perPage)
                ->offset($page * $perPage),
            'pagination' => [
                'page' => $page,
                'pageSize' => !$perPage ? '6' : $perPage],
        ]);

        if ($items->totalCount == 0) {
            return ReturnStatus::success();
        }

        $data = [];
        foreach ($items->getModels() as $factor) {
            $status = $factor->getStatuses();
            $carts = $factor->carts;
            if (count($carts) > 0) {
                $data[] = [
                    'id' => $factor->id,
                    'code' => $factor->id + 65324,
                    'price' => (int)$factor->price,
                    'discounted_price' => (int) $factor->discounted_price,
                    'delivery_price' => (int)$factor->delivery_price,
                    'date' => \Yii::$app->jdate->date("Y/m/d H:s"),
                    'created_at' => $factor->created_at,
                    'status' => $factor->status,
                    'status_title' => "" . $status[$factor->status],
                    'cart_count' => count($carts),
                    'total_price' => (int)($factor->price - $factor->getTotalDiscount() + $factor->delivery_price)
                ];
            }

        }
        return ReturnStatus::success($data);
    }


    public function actionPending()
    {
        return $this->actionList(Factor::STATUS_PENDING);
    }

    public function actionTopay()
    {
        return $this->actionList(Factor::STATUS_TOPAY);
    }

    public function actionSuccess()
    {
        return $this->actionList(Factor::STATUS_COMPLETED);
    }

    public function actionFailed()
    {
        return $this->actionList(Factor::STATUS_FAILED);
    }

    public function actionDetail($id)
    {
        $page = Yii::$app->request->get('page', 1);
        $page--;

        $factor = Factor::findOne($id);
        if (empty($factor)) {
            return ReturnStatus::failed(ReturnStatus::NOT_FOUND);
        }

        $perPage = Yii::$app->request->get('perPage', 20);
        $items = new ActiveDataProvider([
            'query' => $factor->getCarts()
                ->limit($perPage)
                ->offset($page * $perPage),
            'pagination' => [
                'page' => $page,
                'pageSize' => !$perPage ? '6' : $perPage],
        ]);

        /**
         * @var Cart $cart
         */
        $cartList = [];
        foreach ($items->getModels() as $cart) {
            $product = new ProductComponent($cart->product);
            $cartList[] = [
                'id' => $product->id,
                'image' => $product->getImage(),
                'title' => $product->name,
                'second_name' => $product->second_name,
                'count' => $cart->count,
                'price' => $cart->price,
                'discounted_price' => (int) $cart->discounted_price,
                'discounted_percent' => ($cart->discounted_price / $cart->price) * 100,
                'final_price' => $cart->price - $cart->discounted_price,
            ];
        }

        $status = $factor->getStatuses();
        $carts = $factor->carts;
        $paymentType = $factor->getPaymentTypes();
        $data = [
            'id' => $factor->id,
            'code' => $factor->id + 65324,
            'price' => (int)$factor->price,
            'discounted_price' => (int) $factor->getTotalDiscount(),
            'delivery_price' => (int)$factor->delivery_price,
            'delivery_detail' => "ارسال عادی",
            'date' => \Yii::$app->jdate->date("Y/m/d H:s"),
            'created_at' => $factor->created_at,
            'status' => $factor->status,
            'status_title' => "" . $status[$factor->status],
            'cart_count' => count($carts),
            'payment_type' => $paymentType[$factor->payment_type],
            'total_price' => (int)($factor->price - $factor->getTotalDiscount() + $factor->delivery_price),
            'carts' => $cartList,
        ];

        return ReturnStatus::success($data);

    }

    public function actionSetAddress()
    {
        $address_id = $this->getBodyParam('address_id');
        $factor = BascketComponent::getFactor();
        FactorDelivery::deleteAll(['factor_id' => $factor->id]);
        $deliver = new FactorDelivery();
        $deliver->factor_id = $factor->id;
        $deliver->address_id = $address_id;
        if ($deliver->save()) {
            return ReturnStatus::success();
        }
        return ReturnStatus::failed(ReturnStatus::ERROR_NOT_SAVED, $deliver->getErrors());
    }

    public function actionSetPaymentMethod()
    {
        $method_id = $this->getBodyParam('method_id');

        $factor = BascketComponent::getFactor();
        $factor->payment_type = $method_id;
        if ($factor->save()) {
            return ReturnStatus::success(
                [
                    'url' => 'https://www.example.com/?launch/factor/SetPaymentMethod'
                ]
            );
        }
        return ReturnStatus::failed(ReturnStatus::ERROR_NOT_SAVED, $factor->getErrors());
    }

    public function actionSetDeliveryTime()
    {
        $time_id = $this->getBodyParam('time_id');
        $factor = BascketComponent::getFactor();

        $deliver = FactorDelivery::findOne(['factor_id' => $factor->id]);

        if (empty($deliver)) {
            return ReturnStatus::failed(ReturnStatus::ERROR_NOT_SAVED, 'آدرسی برای این مرسوله انتخاب نشده ');
        }
        $deliver->delivery_time = $time_id;
        if ($deliver->save()) {
            return ReturnStatus::success();
        }
        return ReturnStatus::failed(ReturnStatus::ERROR_NOT_SAVED, $deliver->getErrors());
    }

    public function actionSetDeliveryMethod()
    {
        $method_id = $this->getBodyParam('method_id');
        $factor = BascketComponent::getFactor();

        $deliver = FactorDelivery::findOne(['factor_id' => $factor->id]);

        if (empty($deliver)) {
            return ReturnStatus::failed(ReturnStatus::ERROR_NOT_SAVED, 'آدرسی برای این مرسوله انتخاب نشده ');
        }
        $deliver->delivery_method = $method_id;
        if ($deliver->save()) {
            return ReturnStatus::success(CartController::getPrice());
        }
        return ReturnStatus::failed(ReturnStatus::ERROR_NOT_SAVED, $deliver->getErrors());
    }

}
