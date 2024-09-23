<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%invoice}}`.
 */
class m240923_134049_create_invoice_table extends Migration
{
       public function safeUp()
      {
      $this->createTable('{{%invoice}}', [
      'id' => $this->primaryKey(),
      'customer_id' => $this->integer()->notNull(),
      'project_id' => $this->integer()->notNull(),
      'invoice_number' =>$this->string(),
      'po' => $this->string(),
      'note' => $this->text(),
      'terms'=> $this->string(),
      'discount' => $this->integer(),
      'total_amount' => $this->decimal(20,0),
      'invoice_date' => $this->date(),
      'due_date' => $this->date(),
      'status' => $this->string(),
      'created_at' => $this->bigInteger(),
      'updated_at' => $this->bigInteger(),
      'created_by' => $this->string(),
      'updated_by' => $this->string(),
      ]);

      $this->addForeignKey(
      'fk_invoice_customer_id',
      '{{%invoice}}',
      'customer_id',
      '{{%customer}}',
      'id',
      'CASCADE',
      'CASCADE'
      );
      $this->addForeignKey(
      'fk_invoice_project_id',
      '{{%invoice}}',
      'project_id',
      '{{%project}}',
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
        $this->dropTable('{{%invoice}}');
    }
}
