<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%invoice_source}}`.
 */
class m241015_064146_add_address_column_to_invoice_source_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%invoice_source}}', 'address', $this->text()->after('omit_tax'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%invoice_source}}', 'address');
    }
}
