<?php

use yii\db\Migration;

/**
 * Class m241002_120204_change_start_date_type_in_project_service
 */
class m241002_120204_change_start_date_type_in_project_service extends Migration
{


    public function up()
    {
        $this->alterColumn('project_service', 'start_date', $this->date());
    }

    public function down()
    {

        $this->alterColumn('project_service', 'start_date', $this->timestamp());
    }
}
