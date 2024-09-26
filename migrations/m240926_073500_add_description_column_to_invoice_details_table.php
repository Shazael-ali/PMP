<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%invoice_details}}`.
 */
class m240926_073500_add_description_column_to_invoice_details_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%invoice_details}}', 'description', $this->string()->after('currency'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%invoice_details}}', 'description');
    }
}
