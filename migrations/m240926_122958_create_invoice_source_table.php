<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%invoice_source}}`.
 */
class m240926_122958_create_invoice_source_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%invoice_source}}', [
            'id' => $this->primaryKey(),
            'country_id' => $this->integer()->notNull(),
            'name' => $this->string(),
            'tax' => $this->integer(),
            'omit_tax' => $this->boolean(),
            'status' => $this->string(),
            'created_at' => $this->bigInteger(),
            'updated_at' => $this->bigInteger(),
            'created_by' => $this->string(),
            'updated_by' => $this->string(),
        ]);

          $this->addForeignKey(
          'fk_invoice_source_country_id',
          '{{%invoice_source }}',
          'country_id',
          '{{%country}}',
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
        $this->dropTable('{{%invoice_source}}');
    }
}
