<?php

namespace app\models;

use app\enums\QuotationStatus;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "project".
 *
 * @property int $id
 * @property int $customer_id
 * @property int $quotation_id
 * @property int|null $name
 * @property string|null $curn_phase
 * @property string|null $description
 * @property string|null $start_date
 * @property string|null $end_date
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 * @property Customer $customer
 * @property Quotation $quotation
 */
class Project extends \yii\db\ActiveRecord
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
        return 'project';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['customer_id', 'quotation_id', 'name', 'status'], 'required'],
            ['description', 'string', 'max' => 255],
             [['description'], 'trim'],
             ['curn_phase', 'string'],
            [['start_date', 'end_date'], 'safe', 'on' => 'update'],
            // [['end_date'], 'validateEndDate'],
            ['end_date', 'compare', 'compareAttribute' => 'start_date', 'operator' => '>', 'message' => 'End Date must be greater than Start date.'],
            [['created_at'], 'integer'],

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
            'quotation_id' => 'Quotation Name',
            'name' => 'Project Name',
            'curn_phase' => 'Current Phase',
            'description' => 'Description',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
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
    /**
     * Gets query for [[Quotation]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getQuotation()
    {
        return $this->hasOne(Quotation::class, ['id' => 'quotation_id']);
    }

    public function getProjectHistory()
    {
        return $this->hasMany(ProjectHistory::class, ['project_id' => 'id']);
    }

    public function validateEndDate($attribute, $params)
    {
        if (($this->start_date == $this->end_date) || ($this->end_date < $this->start_date)) {
            $this->addError($attribute, 'End date must be greater than to start date');
        }
    }



    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        //get the quotation id related for the model project i saved
        $quotation = Quotation::findOne([
            'id' => $this->quotation_id,
            'customer_id' => $this->customer_id,
        ]);

        if ($quotation !== null) {
            // Find the related Version using the quotation_id from the found Quotation
            $version = Version::findOne([
                'quotation_id' => $quotation->id,
            ]);

            if ($version !== null) {
                $version->status = QuotationStatus::ACCEPTED;
                $quotation->status = QuotationStatus::ACCEPTED;

                // Save the updated Version
                if (!$version->save()) {
                    \Yii::error("Failed to update Version for Project ID: {$this->id}");
                }

                // Save the updated Quotation
                if (!$quotation->save()) {
                    \Yii::error("Failed to update Quotation for Project ID: {$this->id}");
                }
            } else {
                \Yii::warning("No related Version found for Quotation ID: {$quotation->id}");
            }
        } else {
            \Yii::warning("No related Quotation found for Project ID: {$this->id}");
        }
    }


}
