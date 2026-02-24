<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInventoryTable extends Migration
{
    public function up()
    {
        // Only create table if it doesn't exist
        if (!$this->db->tableExists('inventory')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '255',
                ],
                'stock' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'unit' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '50',
                ],
                'threshold' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 5,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('inventory');
        }
    }

    public function down()
    {
        $this->forge->dropTable('inventory');
    }
}
