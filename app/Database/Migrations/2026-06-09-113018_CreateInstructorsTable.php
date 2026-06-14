<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInstructorsTable extends Migration
{
    public function up()
    {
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
            'full_name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'dob' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'qualification' => [
                'type' => 'ENUM',
                'constraint' => ['High School Diploma', 'C Certificate', 'AA Degree', 'A Degree', 'BSc', 'BA', 'Master Degree', 'PhD'],
                'null' => true,
            ],
            'teaching_level' => [
                'type' => 'ENUM',
                'constraint' => ['Early Childhood', 'Kindergarten', 'Elementary', 'Junior High', 'Senior High', 'Vocational'],
                'null' => true,
            ],
            'position' => [
                'type' => 'ENUM',
                'constraint' => ['Principal', 'Vice Principal', 'Dean', 'Registrar', 'Instructor'],
                'null' => true,
            ],
            'citizen_id_number' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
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
        $this->forge->addForeignKey('school_id', 'schools', 'id', 'CASCADE', 'CASCADE', 'fk_instructors_school_id');
        $this->forge->addForeignKey('academic_year_id', 'academic_years', 'id', 'CASCADE', 'CASCADE', 'fk_instructors_academic_year_id');
        $this->forge->createTable('instructors');
    }

    public function down()
    {
        $this->forge->dropTable('instructors');
    }
}