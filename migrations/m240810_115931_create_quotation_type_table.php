<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%quotation_type}}`.
 */
class m240810_115931_create_quotation_type_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%quotation_type}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(),
            'status' =>$this->string(),
            'code'=> $this->string(),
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
        $this->dropTable('{{%quotation_type}}');
    }
}
