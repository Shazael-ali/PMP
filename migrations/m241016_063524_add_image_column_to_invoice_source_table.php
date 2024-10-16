<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%invoice_source}}`.
 */
class m241016_063524_add_image_column_to_invoice_source_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%invoice_source}}', 'image', $this->string()->after('address'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%invoice_source}}', 'image');
    }
}
