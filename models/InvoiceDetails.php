<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "invoice_details".
 *
 * @property int $id
 * @property int $invoice_id
 * @property string $item
 * @property int $qty
 * @property int|null $discount
 * @property float|null $rate
 * @property float|null $amount
 * @property string|null $target
 * @property string|null $discount_rate
 * @property int|null $tax
 * @property string|null $currency
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property Invoice $invoice
 */
class InvoiceDetails extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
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
            [['invoice_id', 'item', 'qty'], 'required'],
            [['invoice_id', 'qty', 'discount', 'tax', 'created_at', 'updated_at'], 'integer'],
            [['rate', 'amount'], 'number'],
            [['item', 'target', 'discount_rate', 'currency', 'created_by', 'updated_by'], 'string', 'max' => 255],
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
            'discount' => 'Discount',
            'rate' => 'Rate',
            'amount' => 'Amount',
            'target' => 'Target',
            'discount_rate' => 'Discount Rate',
            'tax' => 'Tax',
            'currency' => 'Currency',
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
