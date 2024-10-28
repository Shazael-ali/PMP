<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "invoice_source".
 *
 * @property int $id
 * @property int $country_id
 * @property string|null $name
 * @property int|null $tax
 * @property int|null $omit_tax
 * @property string|null $status
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 */
class InvoiceSource extends \yii\db\ActiveRecord
{
        public $image;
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
        return 'invoice_source';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['country_id','file_image'], 'required'],
            [['country_id', 'tax', 'omit_tax', 'created_at', 'updated_at'], 'integer'],
            [['name', 'status', 'created_by', 'updated_by'], 'string', 'max' => 255],
            [['file_image'],'string'],
            [['image'], 'file','skipOnEmpty' => false,'extensions' => 'png'],
            [['address'],'string'],
            ['tax', 'compare', 'compareValue' => 0, 'operator' => '>=', 'type' => 'number', 'message'=>'tax must be positive number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'country_id' => 'Country Name',
            'name' => 'Source',
            'tax' => 'Tax  %',
            'omit_tax' => 'Omit Tax',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

        public function getCountry()
        {
        return $this->hasOne(Country::class, ['id' => 'country_id']);
        }

         // get image relative path
         public function getRelativeImagePath($url)
         {
         $relative_path = parse_url($url, PHP_URL_PATH);
         return ltrim($relative_path, '/');
         }


}
