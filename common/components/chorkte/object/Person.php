<?php
// ($user = common\models\User::findOne(5));$user->activation_code+=1;$user->save();$user->errors
namespace common\components\chorkte\object;
/**
 * @method void setName(string $value)
 * @method void setMobile(string $value)
 * @method void setFirstName(string $value)
 * @method void setLast(string $value)
 * @method void setNikName(string $value)
 */
class Person extends ChortkeObject
{
    protected $attributes = [
        'personType' => 'customer',
        'personTypeId' => 1,
//        'formType' => 'customer',
    ];
    protected $mainFields = [
        'accountingCode',
        'nickName',
        'firstName',
        'lastName',
        'title',
        'company',
        'description',
        'active',
        'personType',
        'personTypeId',
    ];

    public function __construct($nickName, $id)
    {
        $this->attributes['nickName'] = $nickName;
        $this->attributes['accountingCode'] = $id;
        parent::__construct();

    }
}
