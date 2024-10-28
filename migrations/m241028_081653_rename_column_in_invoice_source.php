<?php

use yii\db\Migration;

/**
 * Class m241028_081653_rename_column_in_invoice_source
 */
class m241028_081653_rename_column_in_invoice_source extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m241028_081653_rename_column_in_invoice_source cannot be reverted.\n";

        return false;
    }

        public function up()
        {
        $this->renameColumn('invoice_source', 'image', 'file_image');
        }

        public function down()
        {
        $this->renameColumn('invoice_source', 'file_image', 'image');
        }

}
