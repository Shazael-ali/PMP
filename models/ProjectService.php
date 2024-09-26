<?php

namespace app\models;

use app\enums\ServiceStatus;
use DateInterval;
use DateTime;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "project_service".
 *
 * @property int $id
 * @property int $project_id
 * @property int $service_id
 * @property int $currency_id
 * @property float $price
 * @property string|null $duration
 * @property string|null $status
 * @property string $start_date
 * @property string $next_due_date
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property Project $project
 * @property Currency $currency
 * @property Service  $service
 *
 */
class ProjectService extends \yii\db\ActiveRecord
{
    public $name;
    public static function tableName()
    {
        return 'project_service';
    }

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
    public function rules()
    {
        return [
            [['project_id', 'service_id', 'currency_id', 'price', 'duration', 'status', 'start_date'], 'required'],
            [['start_date','next_due_date','name'], 'safe'],
              ['next_due_date', 'compare', 'compareAttribute' => 'start_date', 'operator' => '>', 'message' => 'next due date  must be greater than start date.'],


        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'project_id' => 'Project Name',
            'service_id' => 'Service Name',
            'price' => 'Price',
            'duration' => 'Duration',
            'status' => 'Status',
            'currency_id' => 'Currency',
            'start_date' => 'Start Date',
            'next_due_date' => 'Next due Date',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * Gets query for [[Project]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Project::class, ['id' => 'project_id']);
    }
    public function getCurrency()
    {
        return $this->hasOne(Currency::class, ['id' => 'currency_id']);
    }
       public function getCurrencyName()
       {
       return $this->getAttribute('currency_name');
       }
    public function getService()
    {
        return $this->hasOne(Service::class, ['id' => 'service_id']);
    }

    public static function checkAvailbleService($model)
    {

        return self::find()
            ->joinWith(['project', 'service'])
            ->where(['project_service.project_id' => $model->project_id])
            ->andWhere(['project_service.service_id' => $model->service_id])
            ->andWhere(['!=', 'project_service.status', ServiceStatus::CANCEL])
            ->count();
    }


}
