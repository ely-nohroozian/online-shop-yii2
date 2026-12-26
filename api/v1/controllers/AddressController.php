<?php

namespace api\v1\controllers;

use common\components\JwtComponent;
use common\components\ReturnStatus;
use common\models\buy\Address;

class AddressController extends MainController
{

    protected $loginedActions = ['address-list', 'newAddress'];

    public function actionProvinceList()
    {

        $data = [];
        $provinces = \common\models\general\Province::find()->orderBy('name asc')->all();
        if (empty($provinces)) {
            return ReturnStatus::success();
        }

        foreach ($provinces as $province) {
            $data[] = [
                'id' => $province->id,
                'name' => $province->name,
            ];
        }
        return ReturnStatus::success($data);
    }

    public function actionCityList()
    {
        $provinceId = $this->bodyParams['provinceId'];
        if ($provinceId == false) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES, ['provinceId']);
        }
        $provinceId = intval($this->bodyParams['provinceId']);
        $data = [];
        $cities = \common\models\general\City::find()->where(['state_id' => $provinceId])->all();
        if (empty($cities)) {
            return ReturnStatus::success();
        }

        foreach ($cities as $city) {
            $data[] = [
                'id' => $city->id,
                'name' => $city->name,
            ];
        }
        return ReturnStatus::success($data);
    }

    public function actionAddressList()
    {

        $addresses = Address::findAll(['user_id' => \Yii::$app->user->getId()]);
        if (empty($addresses)) {
            return ReturnStatus::success();
        }

        $data = [];
        foreach ($addresses as $address) {

            $x = $address->point;
            $lat = $lng = "";
            if (!empty($x)) {
                $res = unpack("lSRID/CByteOrder/lTypeInfo/dX/dY", $x);
                $lat = $res['X'];
                $lng = $res['Y'];
            }

            $data[] = [
                'id' => $address->id,
                'title' => $address->title,
                'city' => $address->city->name,
                'address' => $address->address,
                'phone' => $address->phone,
                'receiver' => $address->receiver,
                'postalcode' => $address->postalcode,
                'lat' => $lat,
                'lng' => $lng,
            ];
        }
        return ReturnStatus::success($data);
    }

    public function actionNewAddress()
    {

        if (empty($this->bodyParams['title']) || empty($this->bodyParams['cityId']) || empty($this->bodyParams['address']) || empty($this->bodyParams['phone']) || empty($this->bodyParams['receiver']) || empty($this->bodyParams['postalcode']) || empty($this->bodyParams['lat']) || empty($this->bodyParams['long'])) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES, ['title', 'cityId', 'address', 'phone', 'receiver','lat', 'long']);
        }


        if (empty($this->bodyParams['id'])) {
            $model = new Address();
        } else {
            $model = Address::find()
                ->andWhere(['id' => $this->bodyParams['id']])
                ->andWhere(['user_id' => \Yii::$app->user->getId()])
                ->one();
            if (empty($model)) {
                return ReturnStatus::failed(ReturnStatus::INVALID_DATA);
            }
        }
        $model->title = $this->bodyParams['title'];
        $model->city_id = $this->bodyParams['cityId'];
        $model->address = $this->bodyParams['address'];
        $model->phone = $this->bodyParams['phone'];
        $model->receiver = $this->bodyParams['receiver'];
        $model->postalcode = $this->bodyParams['postalcode'];
        $model->user_id = \Yii::$app->user->getId();
        $model->point = $this->bodyParams['lat'] . "," . $this->bodyParams['long'];

        if ($model->save()) {
            return ReturnStatus::success($model->id);
        } else {
            return ReturnStatus::failed(ReturnStatus::ERROR_NOT_SAVED, $model->getErrors());
        }

    }

    public function actionView($id)
    {
        $address = Address::find()
            ->andWhere(['id' => $id])
            ->andWhere(['user_id' => \Yii::$app->user->getId()])
            ->one();
        if (empty($address)) {
            return ReturnStatus::failed(ReturnStatus::INVALID_DATA);
        }

        $x = $address->point;
        $lat = $lng = "";
        if (!empty($x)) {
            $res = unpack("lSRID/CByteOrder/lTypeInfo/dX/dY", $x);
            $lat = $res['X'];
            $lng = $res['Y'];
        }

        $data = [
            'id' => $address->id,
            'title' => $address->title,
            'city_id' => $address->city->id,
            'city' => $address->city->name,
            'province_id' => $address->city->province->id,
            'province' => $address->city->province->name,
            'address' => $address->address,
            'phone' => $address->phone,
            'receiver' => $address->receiver,
            'postalcode' => $address->postalcode,
            'lat' => $lat,
            'lng' => $lng,
        ];
        return ReturnStatus::success($data);
    }

    public function actionDelete(){

        if (empty($this->bodyParams['id'])) {
            return ReturnStatus::failed(ReturnStatus::REQUIRED_PARAMETRES, ['id']);
        }

        $address = Address::find()
            ->andWhere(['id' => $this->bodyParams['id']])
            ->andWhere(['user_id' => \Yii::$app->user->getId()])
            ->one();
        if (empty($address)) {
            return ReturnStatus::failed(ReturnStatus::INVALID_DATA);
        }
        $address->delete();
        return ReturnStatus::success([]);

    }
}
