<?php

namespace common\models\product;

use common\models\Main;
use Yii;
use common\models\User;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "product_comments".
 *
 * @property int $id
 * @property int|null $product_id
 * @property int|null $user_id
 * @property int|null $created_at
 * @property string|null $comment
 * @property int|null $reply_id
 * @property int|null $active
 *
 * @property User $user
 * @property Product $product
 * @property ProductComments $reply
 * @property ProductComments[] $productComments
 */
class ProductComments extends Main
{
    public $captcha;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_comments';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'product_id', 'user_id', 'created_at', 'reply_id', 'active'], 'integer'],
            [['comment'], 'string'],
            [['product_id'], 'required'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['product_id'], 'exist', 'skipOnError' => false, 'targetClass' => Product::className(), 'targetAttribute' => ['product_id' => 'id']],
            [['reply_id'], 'exist', 'skipOnError' => true, 'targetClass' => ProductComments::className(), 'targetAttribute' => ['reply_id' => 'id']],
            // ['captcha', 'captcha'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'product_id' => Yii::t('app', 'Product ID'),
            'user_id' => Yii::t('app', 'User ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'comment' => Yii::t('app', 'Comment'),
            'reply_id' => Yii::t('app', 'Reply ID'),
            'active' => Yii::t('app', 'Active'),
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::className(), ['id' => 'product_id']);
    }

    /**
     * Gets query for [[Reply]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReply()
    {
        return $this->hasOne(ProductComments::className(), ['id' => 'reply_id']);
    }

    /**
     * Gets query for [[ProductComments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductComments()
    {
        return $this->hasMany(ProductComments::className(), ['reply_id' => 'id']);
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => null,
                'value' => time(),
            ],
        ];
    }

    public function fields()
    {
        return [
            'commentId' => 'id',
            'comment' => 'comment',
            'created_at' => function ($model) {
                return Yii::$app->jdate->date("Y/m/d", $model->created_at);
            },
            'user_id' => function ($model) {
                return (!empty($model->user_id) ? $model->user->name : "ناشناس");
            },
            'replyes' => function ($model) {
                $replyDetails = [];
                $replyes = ProductComments::find()->where(['reply_id' => $model->id, 'active' => ProductComments::STATUS_ACTIVATE])->all();
                if (!empty($replyes)) {
                    foreach ($replyes as $reply) {
                        $replyDetails[] = [
                            'created_at' => $reply->created_at,
                            'comment' => $reply->comment,
                            'user_id' => (!empty($reply->user_id) ? $reply->user->name : "ناشناس")
                        ];
                    }
                }
                return $replyDetails;
            }

        ];
    }

}
