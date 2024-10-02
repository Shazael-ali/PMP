<?php

use yii\db\Migration;


class m241002_120730_change_next_due_date_type_in_project_service extends Migration
{



    public function up()
    {
       $this->alterColumn('project_service', 'next_due_date', $this->date());
    }

    public function down()
    {
       $this->alterColumn('project_service', 'next_due_date', $this->timestamp());
    }

}
