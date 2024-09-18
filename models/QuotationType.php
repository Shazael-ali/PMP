<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "quotation_type".
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $status
 * @property string|null $code
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property Quotation[] $quotations
 */
class QuotationType extends ActiveRecord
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
        return 'quotation_type';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name','status','code'], 'required'],
            [['name'], 'uppercaseFirstLetter'],
            [['code'],'uppercaseLetter'],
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
            'name' => 'Quotation Name',
            'status' => 'Status',
            'code'=> 'Code',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * Gets query for [[Quotations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getQuotations()
    {
        return $this->hasMany(Quotation::class, ['quotation_type_id' => 'id']);
    }

      public function uppercaseFirstLetter($attribute, $params)
      {
      $this->$attribute = ucfirst($this->$attribute);
      }

    //  public function uppercaseLetter($attribute, $params){
    //     $this->attribute = strtoupper($this->attribute);
    //  }
      public function uppercaseLetter($attribute, $params)
      {
      $this->$attribute = strtoupper($this->$attribute);
      }

}
