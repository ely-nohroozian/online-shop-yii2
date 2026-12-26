<?php

namespace common\models;

use common\components\chorkte\object\Person;
use common\components\FileManager;
use common\components\JwtComponent;
use common\models\general\File;
use common\models\group\GroupAdmins;
use common\models\group\GroupRules;
use common\models\user\Group;
use Yii;
use yii\web\IdentityInterface;
use yii\web\UploadedFile;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $username
 * @property string|null $name
 * @property string|null $family
 * @property string|null $mobile
 * @property int $role
 * @property string $auth_key
 * @property string|null $password_hash
 * @property string|null $password_reset_token
 * @property string|null $email
 * @property int $status
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property int|null $image_id
 * @property int|null $activation_code
 * @property string|null $national_code
 * @property string|null $access_token
 * @property int|null $expire_at
 * @property int|null $gender
 * @property int|null $wallet_amount
 *
 * @property Shop[] $shops
 * @property File $image
 * @property UserProfile $profile
 *
 */
class User extends Main implements IdentityInterface
{

    public $groups;
    const ROLE_ADMIN = 1;
    const ROLE_USER = 2;
    const ROLE_Seller = 3;

    const SCENARIO_SIGNUP = 'scenario_signup';
    const SCENARIO_PROFILE = 'scenario_profile';
    const SCENARIO_UPDATE_PROFILE = 'update-profile';

    public $avatar;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['mobile', 'username',  'role'], 'required', 'on' => self::SCENARIO_SIGNUP],
            [['name' , 'family', 'username' , 'phone' , 'address' , 'postal_code'], 'required', 'on' => self::SCENARIO_PROFILE],
            [['mobile' , 'name' , 'family' , 'national_code'], 'required' , 'on' => self::SCENARIO_UPDATE_PROFILE],
            ['mobile' , 'unique','on' => self::SCENARIO_UPDATE_PROFILE],
            ['email' , 'email','on' => self::SCENARIO_UPDATE_PROFILE],
            [['role', 'status', 'created_at', 'updated_at', 'image_id', 'activation_code', 'expire_at', 'gender' ,'wallet_amount' ], 'integer'],
            [['username', 'password_hash', 'password_reset_token', 'email', 'access_token'], 'string', 'max' => 255],
            [['name', 'family', 'auth_key'], 'string', 'max' => 32],
            ['mobile', 'match', 'pattern' => '/^09+[0-9]+[0-9]+[0-9]+[0-9]+[0-9]+[0-9]+[0-9]+[0-9]+[0-9]/'],
            ['mobile', 'trim'],
            [['national_code'], 'string', 'max' => 10,'on' => self::SCENARIO_UPDATE_PROFILE],
            [['username'], 'unique'],
            [['password_reset_token'], 'unique'],
            [['image_id'], 'exist', 'skipOnError' => true, 'targetClass' => File::className(), 'targetAttribute' => ['image_id' => 'id']],
            ['groups' , 'safe'],
            ['groups', 'required',  'when' => function ($model) {
                return $model->role == self::ROLE_ADMIN;
            }, 'whenClient' => "function (attribute, value) {
                return $('#user-role').val() == '1';
            }"],
            [['avatar'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg'],

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'نام کاربری',
            'name' => 'نام',
            'family' => 'نام خانوادگی',
            'mobile' => 'شماره همراه',
            'role' => 'نقش',
            'auth_key' => 'Auth Key',
            'password_hash' => 'Password Hash',
            'password_reset_token' => 'Password Reset Token',
            'email' => 'ایمیل',
            'status' => 'وضعیت',
            'created_at' => 'تاریخ ثبت نام',
            'updated_at' => 'Updated At',
            'image_id' => 'Image ID',
            'activation_code' => 'Activation Code',
            'national_code' => 'کدملی',
            'access_token' => 'Access Token',
            'expire_at' => 'Expire At',
            'gender' => 'جنسیت',
            'groups' => "گروه های کاربری" ,
            'wallet_amount' => 'موجودی'


        ];
    }

    /**
     * Gets query for [[Shops]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getShops()
    {
        return $this->hasMany(Shop::className(), ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Image]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getImage()
    {
        return $this->hasOne(File::className(), ['id' => 'image_id']);
    }

    public static function findIdentityByPasswordResetToken($token)
    {
        return static::find()
            ->where(['password_reset_token' => $token])
            ->one();
    }

    public static function findIdentity($id)
    {
//        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
        return static::findOne(['id' => $id]);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {

        return static::findOne(['access_token' => $token]);
    }

    /**
     * Finds user by username
     *
     * @param string $username
     * @return static|null
     */
    public static function findByUsername($username)
    {
//        return static::findOne(['username' => $username, 'status' => self::STATUS_ACTIVE]);
        return static::findOne(['username' => $username , 'role' => User::ROLE_USER , 'status' => User::STATUS_ACTIVATE]);
    }

    public static function findByPasswordResetToken($token)
    {
        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }

        return static::findOne([
            'password_reset_token' => $token,
            //'status' => self::STATUS_ACTIVE,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * Generates "remember me" authentication key
     */
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    /**
     * Generates new password reset token
     */
    public function generatePasswordResetToken()
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Removes password reset token
     */
    public function removePasswordResetToken()
    {
        $this->password_reset_token = null;
    }


    public function getRoles()
    {
        return [
            self::ROLE_ADMIN => 'ادمین',
            self::ROLE_USER => 'کاربر عادی',
            self::ROLE_Seller => "کاربر فروشنده",
        ];
    }

    public function getRoleName($role = null)
    {
        if ($role === null) {
            $role = $this->role;
            return $this->roles[$role];
        }


    }

    public function signup($mobile)
    {
        $user = $this;
        $user->scenario = self::SCENARIO_SIGNUP;
        $user->created_at = time();
        $user->mobile = $mobile;
        $user->username = $mobile;
        $user->generateAuthKey();
        $user->created_at = time();
        $user->role = User::ROLE_USER;
        $user->status = User::STATUS_INACTIVE;
        $user->created_at = time();
//        $user->activation_code = $code;
        $user->setPassword($this->password_hash);
        if ($user->save()) {
            return $user;
        } else{
            return  false;
        }

    }

    /*
    public function login($mobile)
    {
        $user = User::findOne(['mobile' => $mobile]);

        if (!empty($user)) {
            $user->updated_at = time();
            $user->status = self::STATUS_ACTIVATE;
            if ($user->save()) {
                return JwtComponent::generateByUserId($user->id);
            }
        } else {
            return false;
        }

    }
    */


    public function getAvatarImage(){
        $avatarImage =  FileManager::getFileWithoutCollection($this->id, 'user_avatar' ,false );
        if($avatarImage == false){
            $avatarImage =FileManager::getNoExistImage();
        }
        return $avatarImage;
    }

    public function afterSave($insert, $changedAttributes)
    {
        $image = UploadedFile::getInstances($this, 'avatar');
        if(!empty($image)){
            FileManager::uploadWithoutCollection(current($image), $this->id, 'user_avatar' );
        }


        $this->updateAPI();

        return parent::afterSave($insert, $changedAttributes); // TODO: Change the autogenerated stub

    }

    public function updateAPI(){
        try {
            //($person = common\models\User::findOne(5));$person->created_at+=1;$person->save();$person->errors;
            $chortke = new Person($this->name." ".$this->family, $this->id);
            $chortke->setFirstName($this->name);
            $chortke->setLastName($this->family);
            $chortke->setMobile($this->username);
            $chortke->CreateOrUpdate();
        }catch (\Exception $exception){
            Yii::error('Exception: ' . $exception->getMessage(), 'model\chortke');
        }
    }

    /**
     * Gets query for [[UserProfile]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserProfile()
    {
        return $this->hasOne(UserProfile::className(), ['user_id' => 'id']);
    }

    public function beforeSave($insert)
    {
        if(empty($this->role)){
            $this->role = self::ROLE_USER;
        }
        if($this->isNewRecord){
            $this->created_at = time();
        }

        if(!empty($this->groups)){
            GroupAdmins::deleteAll(['user_id' =>$this->id]);
            if(is_array($this->groups)){
                foreach ($this->groups as $group_id){
                    $groupAdmin = new GroupAdmins();
                    $groupAdmin->user_id = $this->id;
                    $groupAdmin->group_id = $group_id;
                    $groupAdmin->save();
                }
            }
        }

        $this->updated_at = time();
        if(empty($this->auth_key)){
            $this->generateAuthKey();
        }
        return parent::beforeSave($insert); // TODO: Change the autogenerated stub
    }

    public function getGroup()
    {
        return $this->hasMany(GroupRules::className(), ['id' => 'group_id'])
            ->via("groupRules");
    }

    public function getGroupRules()
    {
        return $this->hasMany(GroupAdmins::className(), ['user_id' => 'id']);
    }

}
