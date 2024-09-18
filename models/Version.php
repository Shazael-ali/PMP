<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "version".
 *
 * @property int $id
 * @property int $currency_id
 * @property int $quotation_id
 * @property string|null $reference
 * @property int|null $duration
 * @property float $amount
 * @property string|null $description
 * @property string|null $pdf_file
 * @property string|null $status
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property Currency $currency
 * @property Quotation $quotation
 */
class Version extends \yii\db\ActiveRecord
{
     public $file;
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
        return 'version';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
             [['quotation_id','duration','status','currency_id'], 'required'],
             // [['pdf_file'], 'required', 'message' => 'Please select a PDF file.'],
             [['pdf_file'],'string'],
             [['file'], 'file','skipOnEmpty' => true,'extensions' => 'pdf', 'message' => 'Only PDF files are allowed.'],
             [['amount','duration'] ,'number'],
             ['reference','string'],
             [['description'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'currency_id' => 'Currency Name',
            'quotation_id' => 'Quotation Name',
            'reference' => 'Reference',
            'duration' => 'Duration (Weeks)',
            'amount' => 'Amount',
            'description' => 'Description',
            'pdf_file' => 'Pdf File',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * Gets query for [[Currency]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCurrency()
    {
        return $this->hasOne(Currency::class, ['id' => 'currency_id']);
    }

    /**
     * Gets query for [[Quotation]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getQuotation()
    {
        return $this->hasOne(Quotation::class, ['id' => 'quotation_id']);
    }
      public function generateReference(){
      return $this->quotation->id.'-'.$this->quotation->customer->code.'-'.$this->quotation->quotationType->code.'-'.date('my');
      }

       public function getVersionPhases()
       {
       return $this->hasMany(VersionPhase::class, ['version_id' => 'id']);
       }

     public function getPhase() {
     return Phase::find()
     ->innerJoin('version_phase', 'version_phase.phase_id = phase.id')
     ->where(['version_phase.version_id' => $this->id])
     ->select(['phase.name'])
     ->scalar();
     }

}
