<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%project}}`.
 */
class m240819_074807_create_project_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
                   $this->createTable('{{%project}}', [
                   'id' => $this->primaryKey(),
                   'customer_id' => $this->integer()->notNull(),
                   'quotation_id' => $this->integer()->notNull(),
                   'name' =>$this->string(),
                   'curn_phase'=>$this->string(),
                   'description'=>$this->string(),
                   'start_date'=>$this->date(),
                   'end_date' =>$this->date(),
                   'status'=>$this->string(),
                   'created_at'=> $this->bigInteger(),
                   'updated_at'=>$this->bigInteger(),
                   'created_by'=> $this->string(),
                   'updated_by'=>$this->string(),

                   ]);

                   $this->addForeignKey(
                   'fk_project_customer_id',
                   '{{%project}}',
                   'customer_id',
                   '{{%customer}}',
                   'id',
                   'CASCADE',
                   'CASCADE'
                   );
                   $this->addForeignKey(
                   'fk_project_quotation_id',
                   '{{%project}}',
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
        $this->dropTable('{{%project}}');
    }
}
