<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ChangeFreeWashToInt extends Migration
{
    public function up()
    {
        // Check if column exists and modify only if it's TINYINT
        if ($this->db->fieldExists('free_wash_available', 'members')) {
            $fieldData = $this->db->getFieldData('members');
            $freeWashField = null;
            foreach ($fieldData as $field) {
                if ($field->name === 'free_wash_available') {
                    $freeWashField = $field;
                    break;
                }
            }

            // Only modify if it's currently TINYINT
            if ($freeWashField && strtolower($freeWashField->type) === 'tinyint') {
                $this->forge->modifyColumn('members', [
                    'free_wash_available' => [
                        'type' => 'INT',
                        'constraint' => 11,
                        'default' => 0,
                        'comment' => 'Number of remaining free wash claims'
                    ]
                ]);
            }
        }
    }

    public function down()
    {
        // Revert back to TINYINT
        $this->forge->modifyColumn('members', [
            'free_wash_available' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
                'comment' => 'Free wash availability (0/1)'
            ]
        ]);
    }
}
