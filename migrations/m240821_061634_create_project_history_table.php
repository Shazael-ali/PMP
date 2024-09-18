<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%project_history}}`.
 */
class m240821_061634_create_project_history_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
    $this->createTable('{{%project_history}}', [
    'id' => $this->primaryKey(),
    'project_id' => $this->integer()->notNull(),
    'phase' => $this->string(),
    'status' => $this->string(),
    'created_at' => $this->bigInteger(),
    'created_by' => $this->string(),
    ]);

    $this->addForeignKey(
    'fk_project_history_project_id',
    '{{%project_history}}',
    'project_id',
    '{{%project}}',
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
        $this->dropTable('{{%project_history}}');
    }
}
