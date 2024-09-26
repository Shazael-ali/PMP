<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%invoice_source}}`.
 */
class m240926_122554_create_invoice_source_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%invoice_source}}', [
            'id' => $this->primaryKey(),

        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%invoice_source}}');
    }
}
