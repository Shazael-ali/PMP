<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%customer}}`.
 */
class m240926_121527_add_country_id_column_to_customer_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%customer}}', 'country_id', $this->integer()->after('business_id'));

         $this->addForeignKey(
         'fk_customer_country_id',
         '{{%customer}}',
         'country_id',
         '{{%country}}',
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
        $this->dropColumn('{{%customer}}', 'country_id');
    }
}
