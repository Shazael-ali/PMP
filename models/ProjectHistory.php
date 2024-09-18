<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "project_history".
 *
 * @property int $id
 * @property int $project_id
 * @property string|null $phase
 * @property string|null $status
 * @property int|null $created_at
 * @property string|null $created_by
 * @property Customer $customer
 * */
class ProjectHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'project_history';
    }

    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::className(),
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at'],

                ],
                'value' => new Expression('NOW()'),
            ],
        ];
    }
    public function rules()
    {
        return [
            [['project_id'], 'required'],
            [['project_id', 'created_at'], 'integer'],
            [['phase', 'status', 'created_by'], 'string', 'max' => 255],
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
            'project_id' => 'Project ID',
            'phase' => 'Phase',
            'status' => 'Status',
            'created_at' => 'Created At',
            'created_by' => 'Created By',

        ];
    }

        public function getProject()
        {
        return $this->hasOne(Project::class, ['id' => 'project_id']);
        }


}
