<?php

namespace app\models;

use app\enums\ContentStatus;
use DateTime;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "customer".
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $code
 * @property int|null $lead
 * @property string|null $status
 * @property int $business_id
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property BusinessType $business
 * @property Country $country
 * @property Contact[] $contacts
 */
class Customer extends \yii\db\ActiveRecord
{
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::className(),
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
                'value' => new Expression('NOW()'),
            ],
        ];
    }
    public static function tableName()
    {
        return 'customer';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'business_id', 'code', 'status','country_id'], 'required'],
            ['name', 'uppercaseFirstLetter'],
            ['code', 'uppercaseLetter'],

            [['lead'], 'default', 'value' => true],
            ['code', 'string', 'min' => 3, 'max' => 3]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Customer Name',
            'code' => 'Code',
            'lead' => 'Lead',
            'status' => 'Status',
            'business_id' => 'Business Type',
            'country_id' => 'Country Name',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * Gets query for [[Business]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBusiness()
    {
        return $this->hasOne(BusinessType::class, ['id' => 'business_id']);
    }

    public function getCountry()
    {
        return $this->hasOne(Country::class, ['id' => 'country_id']);
    }
    public function getContacts()
    {
        return $this->hasMany(Contact::class, ['customer_id' => 'id']);
    }
    public function getQuotations()
    {
        return $this->hasMany(Quotation::class, ['customer_id' => 'id']);
    }
    public function getProjects()
    {
        return $this->hasMany(Project::class, ['customer_id' => 'id']);
    }
    public function uppercaseFirstLetter($attribute, $params)
    {
        $this->$attribute = ucfirst($this->$attribute);
    }
    public function uppercaseLetter($attribute, $params)
    {
        $this->$attribute = strtoupper($this->$attribute);
    }
    //dep drop function
    public static function getCustomers()
    {

        return self::find()->where(['status' => ContentStatus::ACTIVE])->select(['name', 'id'])->indexBy('id')->column();
    }
    public static function getCustomersByCountry($source_id){

      $country = InvoiceSource::find()->where(['status' => ContentStatus::ACTIVE, 'id' => $source_id])->select(['country_id'])->one();

      $customers = self::find()->where(['status' => ContentStatus::ACTIVE, 'country_id' => $country])
      ->select(['id', 'name'])
      ->asArray()
      ->all();

      $output = [];
      foreach ($customers as $customer) {
      $output[] = ['id' => $customer['id'], 'name' => $customer['name']];
      }

      return $output;
      var_dump($output); // or print_r($output);
      exit;

    }
}
