<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddContactToInstructors extends Migration
{
    public function up()
    {
        $fields = [
            'contact' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'citizen_id_number'
            ]
        ];

        $this->forge->addColumn('instructors', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('instructors', 'contact');
    }
}
