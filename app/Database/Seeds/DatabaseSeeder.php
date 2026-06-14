<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Clear existing data (optional - comment if you want to keep)
        // $this->db->table('students')->truncate();
        // $this->db->table('instructors')->truncate();
        // $this->db->table('schools')->truncate();
        // $this->db->table('academic_years')->truncate();
        // $this->db->table('user_roles')->truncate();
        // $this->db->table('users')->truncate();
        // $this->db->table('roles')->truncate();
        // $this->db->table('permissions')->truncate();
        
        // Run seeders in order
        $this->call('App\Database\Seeds\RoleSeeder');
        $this->call('App\Database\Seeds\PermissionSeeder');
        $this->call('App\Database\Seeds\AdminUserSeeder');
        $this->call('App\Database\Seeds\AcademicYearSeeder');
        $this->call('App\Database\Seeds\SchoolSeeder');
        
        echo "All seeders completed successfully!\n";
    }
}