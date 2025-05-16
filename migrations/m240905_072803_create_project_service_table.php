<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%project_service}}`.
 */
class m240905_072803_create_project_service_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%project_service}}', [
            'id' => $this->primaryKey(),
            'project_id' => $this->integer()->notNull(),
            'service_id' => $this->integer()->notNull(),
            'currency_id' => $this->integer()->notNull(),
            'price' => $this->decimal(10, 1)->notNull(),
            'duration' => $this->string(),
            'start_date' => $this->timestamp(),
            'next_due_date' => $this->timestamp()->null(),
            'status' => $this->string(),
            'created_at' => $this->bigInteger(),
            'updated_at' => $this->bigInteger(),
            'created_by' => $this->string(),
            'updated_by' => $this->string(),

        ]);

        $this->addForeignKey(
            'fk_project_service_project_id',
            '{{%project_service}}',
            'project_id',
            '{{%project}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk_project_service_service_id',
            '{{%project_service}}',
            'service_id',
            '{{%service}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_project_service_currency_id',
            '{{%project_service}}',
            'currency_id',
            '{{%currency}}',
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
        $this->dropTable('{{%project_service}}');
    }
}
