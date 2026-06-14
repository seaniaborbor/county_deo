<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddApprovalFieldsToSchools extends Migration
{
    public function up()
    {
        $fields = [
            'approved_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'created_by'
            ],
            'approved_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'approved_by'
            ],
            'rejection_reason' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'approved_at'
            ]
        ];
        
        $this->forge->addColumn('schools', $fields);
        $this->forge->addForeignKey('approved_by', 'users', 'id', 'SET NULL', 'CASCADE', 'fk_schools_approved_by');
    }

    public function down()
    {
        $this->forge->dropForeignKey('schools', 'fk_schools_approved_by');
        $this->forge->dropColumn('schools', 'approved_by');
        $this->forge->dropColumn('schools', 'approved_at');
        $this->forge->dropColumn('schools', 'rejection_reason');
    }
}