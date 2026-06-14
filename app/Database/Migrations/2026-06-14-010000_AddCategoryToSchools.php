<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCategoryToSchools extends Migration
{
    public function up()
    {
        $this->forge->addColumn('schools', [
            'category' => [
                'type' => 'ENUM',
                'constraint' => ['Public', 'Private', 'Faith Based', 'Others'],
                'default' => 'Others',
                'after' => 'school_type',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('schools', 'category');
    }
}
