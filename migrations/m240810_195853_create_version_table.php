<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%version}}`.
 */
class m240810_195853_create_version_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
               $this->createTable('{{%version}}', [
               'id' => $this->primaryKey(),
               'currency_id' => $this->integer()->notNull(),
               'quotation_id' => $this->integer()->notNull(),
               'reference' => $this->string(),
               'duration' => $this->integer(),
               'amount' => $this->decimal(10, 1)->notNull(),
               'description' => $this->string(),
               'pdf_file' => $this->string(),
               'status' => $this->string(),
               'created_at' => $this->bigInteger(),
               'updated_at' => $this->bigInteger(),
               'created_by'=> $this->string(),
               'updated_by'=>$this->string(),

               ]);
               $this->addForeignKey(
               'fk_version_currency_id',
               '{{%version}}',
               'currency_id',
               '{{%currency}}',
               'id',
               'CASCADE',
               'CASCADE'
               );
               $this->addForeignKey(
               'fk_version_quotation_id',
               '{{%version}}',
               'quotation_id',
               '{{%quotation}}',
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
        $this->dropTable('{{%version}}');
    }
}
