<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%customer}}`.
 */
class m240810_110753_create_customer_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%customer}}', [
            'id' => $this->primaryKey(),
            'name'=>$this->string(),
            'code'=> $this->string(),
            'lead'=> $this->boolean(),
            'status'=>$this->string(),
            'business_id'=>$this->integer()->notNull(),
            'created_at' => $this->bigInteger(),
            'updated_at' => $this->bigInteger(),
            'created_by'=> $this->string(),
            'updated_by'=>$this->string(),
        ]);

         $this->addForeignKey(
         'fk_customer_business_id',
         '{{%customer}}',
         'business_id',
         '{{%business_type}}',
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
        $this->dropTable('{{%customer}}');
    }
}
