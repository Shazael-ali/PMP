<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%quotation}}`.
 */
class m240810_120554_create_quotation_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%quotation}}', [

            'id' => $this->primaryKey(),
            'curn_reference'=> $this->string(),
            'status' => $this->string(),
            'amount' => $this->decimal(10,2),
            'customer_id'=> $this->integer()->notNull(),
            'quotation_type_id' => $this->integer()->notNull(),
            'created_at'=> $this->bigInteger(),
            'updated_at'=>$this->bigInteger(),
            'created_by'=> $this->string(),
            'updated_by'=>$this->string(),
        ]);

         $this->addForeignKey(
         'fk_quotation_customer_id',
         '{{%quotation}}',
         'customer_id',
         '{{%customer}}',
         'id',
         'CASCADE',
         'CASCADE'
         );
            $this->addForeignKey(
            'fk_quotation_quotation_type_id',
            '{{%quotation}}',
            'quotation_type_id',
            '{{%quotation_type}}',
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
        $this->dropTable('{{%quotation}}');
    }
}
