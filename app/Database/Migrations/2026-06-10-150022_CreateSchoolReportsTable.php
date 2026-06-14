<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSchoolReportsTable extends Migration
{
    public function up()
    {
        // School Annual Reports Table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'school_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'academic_year_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            // Student Statistics
            'total_male_students' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'total_female_students' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'total_students' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            // Dropout Statistics
            'dropout_male' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'dropout_female' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'total_dropout' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            // Academic Results
            'total_promoted' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'total_failed' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            // Additional Info
            'additional_notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'submission_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['pending', 'reviewed', 'approved', 'rejected'],
                'default' => 'pending',
            ],
            'reviewed_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'review_comments' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'reviewed_at' => [
                'type' => 'DATETIME',
                'null' => true,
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
        $this->forge->addForeignKey('school_id', 'schools', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('academic_year_id', 'academic_years', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('school_reports');
        
        // School Registration Permits Table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'school_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'academic_year_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'permit_file' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'permit_original_name' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'description' => [
                'type' => 'TEXT',
            ],
            'submission_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['pending', 'approved', 'rejected'],
                'default' => 'pending',
            ],
            'reviewed_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'review_comments' => [
                'type' => 'TEXT',
                'null' => true,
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
        $this->forge->addForeignKey('school_id', 'schools', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('academic_year_id', 'academic_years', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('school_registration_permits');
    }

    public function down()
    {
        $this->forge->dropTable('school_reports');
        $this->forge->dropTable('school_registration_permits');
    }
}