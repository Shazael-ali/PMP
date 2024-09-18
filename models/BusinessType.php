<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "business_type".
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $status
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 */
class BusinessType extends ActiveRecord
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
        return 'business_type';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [

            [['name','status'], 'required'],
            [['name'], 'uppercaseFirstLetter'],
            ['name', 'string']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Business Type',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }
 public function uppercaseFirstLetter($attribute, $params)
 {
 $this->$attribute = ucfirst($this->$attribute);
 }
}
