<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%version_phase}}`.
 */
class m240812_062746_create_version_phase_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
         $this->createTable('{{%version_phase}}', [
         'id' => $this->primaryKey(),
         'version_id'=> $this->integer()->notNull(),
         'phase_id' => $this->integer()->notNull(),
         'duration' => $this->integer(),
         'status' => $this->string(),
         'created_at'=> $this->bigInteger(),
         'updated_at'=>$this->bigInteger(),
         'created_by'=> $this->string(),
         'updated_by'=>$this->string(),
         ]);

         $this->addForeignKey(
         'fk_version_phase_version_id',
         '{{%version_phase}}',
         'version_id',
         '{{%version}}',
         'id',
         'CASCADE',
         'CASCADE'
         );
         $this->addForeignKey(
         'fk_version_phase_phase_id',
         '{{%version_phase}}',
         'phase_id',
         '{{%phase}}',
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
        $this->dropTable('{{%version_phase}}');
    }
}
