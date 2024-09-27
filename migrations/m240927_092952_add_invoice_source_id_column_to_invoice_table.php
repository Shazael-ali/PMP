<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%invoice}}`.
 */
class m240927_092952_add_invoice_source_id_column_to_invoice_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%invoice}}', 'invoice_source_id', $this->integer()->after('id'));
          $this->addForeignKey(
          'fk_invoice_invoice_source_id',
          '{{%invoice}}',
           'invoice_source_id',
          '{{%invoice_source}}',
          'id',
          'CASCADE',
          'CASCADE'
          );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%invoice}}', 'invoice_source_id');
    }
}
