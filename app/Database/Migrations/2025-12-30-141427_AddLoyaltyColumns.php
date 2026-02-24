<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLoyaltyColumns extends Migration
{
    public function up()
    {
        // Add columns to members table
        $columns = [];
        if (!$this->db->fieldExists('total_visit', 'members')) {
            $columns['total_visit'] = [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
                'after' => 'point'
            ];
        }
        if (!$this->db->fieldExists('free_wash_available', 'members')) {
            $columns['free_wash_available'] = [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
                'after' => 'total_visit'
            ];
        }
        if (!empty($columns)) {
            $this->forge->addColumn('members', $columns);
        }

        // Add discount_percent to transaksi table
        if (!$this->db->fieldExists('discount_percent', 'transaksi')) {
            $this->forge->addColumn('transaksi', [
                'discount_percent' => [
                    'type' => 'INT',
                    'constraint' => 3,
                    'default' => 0,
                    'after' => 'member_id'
                ]
            ]);
        }
    }

    public function down()
    {
        // Remove columns from members table
        $this->forge->dropColumn('members', 'total_visit');
        $this->forge->dropColumn('members', 'free_wash_available');

        // Remove discount_percent from transaksi table
        $this->forge->dropColumn('transaksi', 'discount_percent');
    }
}
