<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "country".
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $code
 * @property string|null $country_code
 * @property string|null $status
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 */
class Country extends \yii\db\ActiveRecord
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
        return 'country';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
             [['name','code','phone_code','status'],'required'],
             [['created_at', 'updated_at'], 'integer'],
             ['name','uppercaseFirstLetter'],
             ['code','uppercaseLetter']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Country Name',
            'code' => 'Code',
            'phone_code' => 'Phone Code',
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
     public function uppercaseLetter($attribute, $params)
     {
     $this->$attribute = strtoupper($this->$attribute);
     }
}
