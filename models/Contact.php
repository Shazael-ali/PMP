<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "contact".
 *
 * @property int $id
 * @property int $customer_id
 * @property string|null $name
 * @property string|null $email
 * @property string|null $job_position
 * @property string|null $phone
 * @property string|null $status
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property Customer $customer
 */
class Contact extends ActiveRecord
{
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
    public static function tableName()
    {
        return 'contact';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
             [['customer_id', 'name', 'phone', 'email', 'status', 'job_position'], 'required'],
             ['email', 'email'],
             [['name','job_position'],'uppercaseFirstLetter'],
             [['phone'], 'match', 'pattern' => '/^(\+?\d{1,4}?[-.\s]?\(?\d{1,3}?\)?[-.\s]?\d{1,4}[-.\s]?\d{1,4}[-.\s]?\d{1,9})$/', 'message' => 'Invalid phone number format'],
             [['email'], 'unique'],
             [['phone'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'customer_id' => 'Customer Name',
            'name' => 'Name',
            'email' => 'Email',
            'job_position' => 'Job Postion',
            'phone' => 'Phone',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * Gets query for [[Customer]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCustomer()
    {
        return $this->hasOne(Customer::class, ['id' => 'customer_id']);
    }

      public function uppercaseFirstLetter($attribute, $params)
      {
      $this->$attribute = ucfirst($this->$attribute);
      }
}
