<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%phase}}`.
 */
class m240812_062732_create_phase_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
      $this->createTable('{{%phase}}', [
      'id' => $this->primaryKey(),
      'name'=> $this->string(),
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
        $this->dropTable('{{%phase}}');
    }
}
