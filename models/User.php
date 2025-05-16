<?php

namespace app\models;

use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string|null $firstname
 * @property string|null $lastname
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $hash_password
 * @property string|null $authkey
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 * @property string|null $type
 */
class User extends \yii\db\ActiveRecord implements IdentityInterface
{
    public $password = '';

    public $confirmPassword = '';

    //  public $user_type;
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::className(),
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
                'value' => new Expression('NOW()'),
            ],
        ];
    }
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
            [['firstname', 'lastname', 'phone', 'email', 'status', 'type'], 'required'],
            [['password', 'confirmPassword'], 'required', 'on' => 'create'],

            [['confirmPassword'], 'compare', 'compareAttribute' => 'password', 'message' => 'sfdsafsf'],
            ['email', 'email'],
            ['status', 'default', 'value' => 'active'],
            [['email', 'authkey'], 'string', 'max' => 255],
            [['password'], 'string', 'min' => 8],
            [['phone'], 'match', 'pattern' => '/^(\+?\d{1,4}?[-.\s]?\(?\d{1,3}?\)?[-.\s]?\d{1,4}[-.\s]?\d{1,4}[-.\s]?\d{1,9})$/', 'message' => 'Invalid phone number format'],
            [['email'], 'unique'],
            [['phone'], 'unique'],
            [['firstname','lastname'], 'uppercaseFirstLetter'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'firstname' => 'First Name',
            'lastname' => 'Last Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'hash_password' => 'Password',
            'password' => 'Password',
            'authkey' => 'Auth Key',
            'status' =>  'Status',
            'type'=> 'Type',
            'created_by' => 'Created By',
            'update_by' => 'Updated By'
        ];
    }
  public function uppercaseFirstLetter($attribute, $params)
  {
  $this->$attribute = ucfirst($this->$attribute);
  }
    public function setPassword($password)
    {
        $this->hash_password = Yii::$app->security->generatePasswordHash($password);
    }

    public function generateAuthKey()
    {
        $this->authkey = Yii::$app->security->generateRandomString();
    }

    public static function findIdentity($id)
    {
        return self::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        throw new NotSupportedException();
    }

    public static function findByUsername($email)
    {
        return self::findOne(['email' => $email]);
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->hash_password);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->authkey;
    }

    public function validateAuthKey($authKey)
    {
        return $this->authkey === $authKey;
    }


}
