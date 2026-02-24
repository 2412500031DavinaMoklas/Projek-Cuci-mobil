<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropRedundantTotalVisit extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('members', 'total_visit');
    }

    public function down()
    {
        $this->forge->addColumn('members', [
            'total_visit' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
                'after' => 'point'
            ]
        ]);
    }
}
