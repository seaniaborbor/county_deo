<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddVerificationFieldsToSchoolData extends Migration
{
    public function up()
    {
        $verificationFields = [
            'verification_status' => [
                'type' => 'ENUM',
                'constraint' => ['pending', 'verified'],
                'default' => 'pending',
                'after' => 'thumbnail',
            ],
            'verified_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'verification_status',
            ],
            'verified_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'verified_by',
            ],
            'verification_comments' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'verified_at',
            ],
        ];

        $this->forge->addColumn('students', $verificationFields);

        $instructorFields = $verificationFields;
        $instructorFields['verification_status']['after'] = 'citizen_id_number';
        $this->forge->addColumn('instructors', $instructorFields);
    }

    public function down()
    {
        $fields = ['verification_status', 'verified_by', 'verified_at', 'verification_comments'];

        $this->forge->dropColumn('students', $fields);
        $this->forge->dropColumn('instructors', $fields);
    }
}
