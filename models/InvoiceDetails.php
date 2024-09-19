<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "invoice_details".
 *
 * @property int $id
 * @property int $invoice_id
 * @property string $item
 * @property int $qty
 * @property float|null $rate
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property Invoice $invoice
 */
class InvoiceDetails extends \yii\db\ActiveRecord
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
        return 'invoice_details';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // [['invoice_id', 'item', 'qty'], 'required'],
            [['invoice_id', 'qty', 'created_at', 'updated_at'], 'integer'],
            [['rate'], 'number'],
            [['qty'], 'default', 'value'=> 1],
            [['item', 'created_by', 'updated_by'], 'string', 'max' => 255],
            [['invoice_id'], 'exist', 'skipOnError' => true, 'targetClass' => Invoice::class, 'targetAttribute' => ['invoice_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'invoice_id' => 'Invoice ID',
            'item' => 'Item',
            'qty' => 'Qty',
            'price' => 'Price',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * Gets query for [[Invoice]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInvoice()
    {
        return $this->hasOne(Invoice::class, ['id' => 'invoice_id']);
    }
}
