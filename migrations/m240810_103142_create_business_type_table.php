<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%business_type}}`.
 */
class m240810_103142_create_business_type_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%business_type}}', [
            'id' => $this->primaryKey(),
             'id' => $this->primaryKey(),
             'name' => $this->string(),
             'status' =>$this->string(),
             'created_at'=> $this->bigInteger(),
             'updated_at'=>$this->bigInteger(),
             'created_by'=> $this->string(),
             'updated_by'=>$this->string(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%business_type}}');
    }
}
