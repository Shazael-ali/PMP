<?php

namespace app\models;

use Psy\Util\Json;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "invoice".
 *
 * @property int $id
 * @property int $customer_id
 * @property int $project_id
 * @property string|null $po
 * @property string|null $note
 * @property string|null $invoice_date
 * @property string|null $end_date
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property Customer $customer
 * @property Project $project
 */
class Invoice extends \yii\db\ActiveRecord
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

    public  $services;
    public $project_name;
    public static function tableName()
    {
        return 'invoice';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['customer_id', 'project_id', 'invoice_source_id', 'invoice_number', 'status', 'invoice_date'], 'required'],
            [['services', 'project_name', 'discount', 'total_amount', 'sub_total', 'tax'], 'safe'],
            [['po', 'note', 'created_by', 'updated_by'], 'string', 'max' => 255],
            //   [['due_date'], 'compareDates'],
            ['due_date', 'compare', 'compareAttribute' => 'invoice_date', 'operator' => '>', 'message' => 'Due Date must be greater than invoice date.'],
            ['discount', 'compare', 'compareValue' => 0, 'operator' => '>=', 'type' => 'number', 'message' => 'Disount must be positive number'],
            ['invoice_number', 'match', 'pattern' => '/^INV-[0-9]{5,}(-[0-9]{2})?$/', 'message' => 'Make Sure That The Number of invoice Should be minium 5 and The structure should be INV-numbers or INV-numbers-year ( year should be in 2 digit )']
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
            'project_id' => 'Project Name',
            'invoice_number' => 'Invoice Number',
            'po' => 'Po',
            'note' => 'Note',
            'invoice_date' => 'Invoice Date',
            'invoice_source_id' => 'Source',
            'due_date' => 'Due Date',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }




    public function getCustomer()
    {
        return $this->hasOne(Customer::class, ['id' => 'customer_id']);
    }
    public function getInvoiceDetails()
    {
        return $this->hasMany(InvoiceDetails::class, ['invoice_id' => 'id']);
    }
    public function getInvoiceSource()
    {
        return $this->hasOne(InvoiceSource::class, ['id' => 'invoice_source_id']);
    }
    public function getProject()
    {
        return $this->hasOne(Project::class, ['id' => 'project_id']);
    }
    //depdrop
    public static function getlistOfProject($customer_id)
    {

        $projects = Project::find()
            ->leftJoin('invoice', 'project.id = invoice.project_id')
            ->where(['project.customer_id' => $customer_id])
            ->andWhere(['invoice.id' => null]) // Only include projects without invoices
            ->select(['project.id', 'project.name'])
            ->asArray()
            ->all();

        return $projects;
    }
    // update depdrop
    public static function getProjects($customer_id)
    {
        return Project::find()->where(['customer_id' => $customer_id])->select(['project.name', 'project.id'])->indexBy('id')->column();
    }

    public static function getListOfServices($project_id)
    {
        $services = ProjectService::find()
            ->innerJoin(['service' => 'service'], 'project_service.service_id = service.id')
            ->innerJoin(['currency' => 'currency'], 'currency.id = project_service.currency_id')
            ->where(['project_id' => $project_id])
            ->select(['service.name', 'service.id', 'price', 'description', 'currency.name AS cur'])
            ->asArray()
            ->all();

        return Json::encode($services);
    }

    public static function getListofInvoiceDetails($invoice_id)
    {
        $details = InvoiceDetails::find()->where(['invoice_id' => $invoice_id])->asArray()->all();
        return Json::encode($details);
    }


    public function beforeSave($insert)
    {
        if ($insert) {

            if (!$this->isAttributeChanged('invoice_number')){
            if ($this->invoice_source_id) {
                // Fetch the related invoice source and country
                $invoiceSource = InvoiceSource::findOne($this->invoice_source_id);
                if ($invoiceSource && $invoiceSource->country) {
                    $countryCode = $invoiceSource->country->code;

                    if ($countryCode) {
                        $this->invoice_number = $this->generateInvoiceNumber($countryCode);

                    }
                }
            }
            }

        }

        return parent::beforeSave($insert);
    }


   public static function generateInvoiceNumber($countryCode)
   {

   if (!$countryCode) {
   return null;
   }

   $currentYear = date('y');

   // Retrieve the last invoice number based on the country code
   $lastInvoice = self::find()
   ->innerJoin('invoice_source', 'invoice.invoice_source_id = invoice_source.id')
   ->innerJoin('country', 'invoice_source.country_id = country.id')
   ->where(['country.code' => $countryCode])
   ->orderBy(['invoice.id' => SORT_DESC])
   ->one();

   if ($lastInvoice === null) {
   $newNumber = 1;
   } else {
   if ($countryCode === 'UAE') {
    // $number = $lastInvoice->invoice_number
     $sequenceNumberString = substr($lastInvoice->invoice_number, 4, -3);
     $newNumber = intval($sequenceNumberString);
     $newNumber +=1;

   } else {
   $lastNumber = substr($lastInvoice->invoice_number, 4);
   $newNumber = (int)$lastNumber + 1;
   }
   }

   if ($countryCode === 'UAE') {
   return 'INV-' . str_pad($newNumber, 5, '0', STR_PAD_LEFT) .'-'. $currentYear;
   } else {
   return 'INV-' . str_pad($newNumber, 5, '0', STR_PAD_LEFT);
   }
   }


}
