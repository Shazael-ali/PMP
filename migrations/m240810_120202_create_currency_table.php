<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%currency}}`.
 */
class m240810_120202_create_currency_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%currency}}', [
             'id' => $this->primaryKey(),
             'name' => $this->string(),
             'status' => $this->string(),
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
        $this->dropTable('{{%currency}}');
    }
}
