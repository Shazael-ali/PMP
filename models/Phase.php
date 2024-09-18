<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "phase".
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $status
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property VersionPhase[] $versionPhases
 */
class Phase extends \yii\db\ActiveRecord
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
        return 'phase';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [

           [['name','status'],'required'],
           ['name', 'match',
           'pattern' => '/^[a-zA-Z\s]+$/',
           'message' => 'You can only contain word characters'],

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Phase Name',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * Gets query for [[VersionPhases]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVersionPhases()
    {
        return $this->hasMany(VersionPhase::class, ['phase_id' => 'id']);
    }
    public function uppercaseLetter($attribute, $params)
    {
    $this->$attribute = strtoupper($this->$attribute);
    }


}
