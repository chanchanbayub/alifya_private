<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropUsiaAnakProgramAhl extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('program_ahl_table', 'usia_anak');
    }

    public function down()
    {
        $this->forge->dropTable('program_ahl_table');
    }
}
