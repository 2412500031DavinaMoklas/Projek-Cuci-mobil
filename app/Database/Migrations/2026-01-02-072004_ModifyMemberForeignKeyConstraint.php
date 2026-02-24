<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ModifyMemberForeignKeyConstraint extends Migration
{
    public function up()
    {
        // Drop the existing foreign key constraint
        $this->forge->dropForeignKey('transaksi', 'fk_member');

        // Add the foreign key constraint back with CASCADE on UPDATE and SET NULL on DELETE
        $this->db->query('ALTER TABLE `transaksi` ADD CONSTRAINT `fk_member` FOREIGN KEY (`member_id`) REFERENCES `members`(`member_id`) ON DELETE SET NULL ON UPDATE CASCADE');
    }

    public function down()
    {
        // Drop the modified foreign key constraint
        $this->forge->dropForeignKey('transaksi', 'fk_member');

        // Add back the original constraint (assuming it was RESTRICT on both)
        $this->db->query('ALTER TABLE `transaksi` ADD CONSTRAINT `fk_member` FOREIGN KEY (`member_id`) REFERENCES `members`(`member_id`) ON DELETE RESTRICT ON UPDATE RESTRICT');
    }
}
