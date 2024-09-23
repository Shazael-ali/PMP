<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%invoice_details}}`.
 */
class m240918_063450_create_invoice_details_table extends Migration
{
        public function safeUp()
        {
        $this->createTable('{{%invoice_details}}', [
        'id' => $this->primaryKey(),
        'invoice_id' =>$this->integer()->notNull(),
        'item' => $this->string()->notNull(),
        'qty'=> $this->integer()->notNull(),
        'discount' => $this->integer(),
        'rate'=> $this->decimal(20,0),
        'amount' => $this->decimal(20,0),
        'target' => $this->string(),
        'discount_rate' => $this->string(),
        'tax'=> $this->integer(),
        'currency' => $this->string(),
        'created_at' => $this->bigInteger(),
        'updated_at' => $this->bigInteger(),
        'created_by' => $this->string(),
        'updated_by' => $this->string(),


        ]);

        $this->addForeignKey(
        'fk_invoice_details_invoice_id',
        '{{%invoice_details}}',
        'invoice_id',
        '{{%invoice}}',
        'id',
        'CASCADE',
        'CASCADE'
        );
        }
    public function safeDown()
    {
        $this->dropTable('{{%invoice_details}}');
    }
}
