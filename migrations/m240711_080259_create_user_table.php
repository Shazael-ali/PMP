<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user}}`.
 */
class m240711_080259_create_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%user}}', [
            'id'       => $this->primaryKey(),
            'firstname' => $this->string(),
            'lastname' => $this->string(),
            'email'    =>  $this->string(),
            'phone'     => $this->string(),
            'hash_password' => $this->string(),
            'authkey'  => $this->string(),
            'status' => "ENUM('active', 'inactive', 'deleted') NOT NULL DEFAULT 'active'",
            'type' => "ENUM('developer', 'master', 'admin','user')",
            'created_at' => $this->bigInteger(),
            'updated_at' => $this->bigInteger(),
            'created_by'=> $this->string(),
            'updated_by'=>$this->string(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%user}}');
    }
}
