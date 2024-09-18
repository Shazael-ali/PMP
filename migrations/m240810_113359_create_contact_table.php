<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%contact}}`.
 */
class m240810_113359_create_contact_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%contact}}', [
            'id' => $this->primaryKey(),
            'customer_id'=> $this->integer()->notNull(),
            'name'=>$this->string(),
            'email' => $this->string(),
            'job_position'=>$this->string(),
            'phone' => $this->string(),
            'status'=>$this->string(),
             'created_at' => $this->bigInteger(),
             'updated_at' => $this->bigInteger(),
             'created_by'=> $this->string(),
             'updated_by'=>$this->string(),
        ]);

         $this->addForeignKey(
         'fk_contact_customer_id',
         '{{%contact}}',
         'customer_id',
         '{{%customer}}',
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
        $this->dropTable('{{%contact}}');
    }
}
