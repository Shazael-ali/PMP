<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "version_phase".
 *
 * @property int $id
 * @property int $version_id
 * @property int $phase_id
 * @property int|null $duration
 * @property string|null $status
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property Phase $phase
 * @property Version $version
 */
class VersionPhase extends \yii\db\ActiveRecord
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
        return 'version_phase';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['version_id', 'phase_id','duration','status'], 'required'],


        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'version_id' => 'Version ID',
            'phase_id' => 'Phase Name',
            'duration' => 'Duration',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * Gets query for [[Phase]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPhase()
    {
        return $this->hasOne(Phase::class, ['id' => 'phase_id']);
    }

    /**
     * Gets query for [[Version]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVersion()
    {
        return $this->hasOne(Version::class, ['id' => 'version_id']);
    }
}
