<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            // School Management
            ['permission_name' => 'school.view', 'permission_description' => 'View schools', 'module' => 'schools'],
            ['permission_name' => 'school.create', 'permission_description' => 'Create schools', 'module' => 'schools'],
            ['permission_name' => 'school.edit', 'permission_description' => 'Edit schools', 'module' => 'schools'],
            ['permission_name' => 'school.delete', 'permission_description' => 'Delete schools', 'module' => 'schools'],
            ['permission_name' => 'school.approve', 'permission_description' => 'Approve schools', 'module' => 'schools'],
            
            // Instructor Management
            ['permission_name' => 'instructor.view', 'permission_description' => 'View instructors', 'module' => 'instructors'],
            ['permission_name' => 'instructor.create', 'permission_description' => 'Create instructors', 'module' => 'instructors'],
            ['permission_name' => 'instructor.edit', 'permission_description' => 'Edit instructors', 'module' => 'instructors'],
            ['permission_name' => 'instructor.delete', 'permission_description' => 'Delete instructors', 'module' => 'instructors'],
            ['permission_name' => 'instructor.import', 'permission_description' => 'Import instructors', 'module' => 'instructors'],
            
            // Student Management
            ['permission_name' => 'student.view', 'permission_description' => 'View students', 'module' => 'students'],
            ['permission_name' => 'student.create', 'permission_description' => 'Create students', 'module' => 'students'],
            ['permission_name' => 'student.edit', 'permission_description' => 'Edit students', 'module' => 'students'],
            ['permission_name' => 'student.delete', 'permission_description' => 'Delete students', 'module' => 'students'],
            ['permission_name' => 'student.import', 'permission_description' => 'Import students', 'module' => 'students'],
            ['permission_name' => 'student.photo', 'permission_description' => 'Manage student photos', 'module' => 'students'],
            
            // Academic Years
            ['permission_name' => 'academic_year.view', 'permission_description' => 'View academic years', 'module' => 'academic_years'],
            ['permission_name' => 'academic_year.create', 'permission_description' => 'Create academic years', 'module' => 'academic_years'],
            ['permission_name' => 'academic_year.edit', 'permission_description' => 'Edit academic years', 'module' => 'academic_years'],
            ['permission_name' => 'academic_year.delete', 'permission_description' => 'Delete academic years', 'module' => 'academic_years'],
            ['permission_name' => 'academic_year.activate', 'permission_description' => 'Activate academic years', 'module' => 'academic_years'],
            
            // Reports
            ['permission_name' => 'report.view', 'permission_description' => 'View reports', 'module' => 'reports'],
            ['permission_name' => 'report.export', 'permission_description' => 'Export reports', 'module' => 'reports'],
            
            // Settings
            ['permission_name' => 'settings.view', 'permission_description' => 'View settings', 'module' => 'settings'],
            ['permission_name' => 'settings.edit', 'permission_description' => 'Edit settings', 'module' => 'settings'],
            
            // Users
            ['permission_name' => 'user.view', 'permission_description' => 'View users', 'module' => 'users'],
            ['permission_name' => 'user.create', 'permission_description' => 'Create users', 'module' => 'users'],
            ['permission_name' => 'user.edit', 'permission_description' => 'Edit users', 'module' => 'users'],
            ['permission_name' => 'user.delete', 'permission_description' => 'Delete users', 'module' => 'users'],
            
            // Messages
            ['permission_name' => 'message.send', 'permission_description' => 'Send messages', 'module' => 'messages'],
            ['permission_name' => 'message.view', 'permission_description' => 'View messages', 'module' => 'messages'],
            
            // Audit Trail
            ['permission_name' => 'audit.view', 'permission_description' => 'View audit trail', 'module' => 'audit'],
        ];
        
        foreach ($permissions as $permission) {
            $permission['created_at'] = date('Y-m-d H:i:s');
            $permission['updated_at'] = date('Y-m-d H:i:s');
            $this->db->table('permissions')->insert($permission);
        }
        
        // Assign all permissions to super_admin role
        $superAdminRole = $this->db->table('roles')->where('role_name', 'super_admin')->get()->getRow();
        
        if ($superAdminRole) {
            $allPermissions = $this->db->table('permissions')->get()->getResult();
            
            foreach ($allPermissions as $permission) {
                // Check if assignment already exists
                $exists = $this->db->table('role_permissions')
                    ->where('role_id', $superAdminRole->id)
                    ->where('permission_id', $permission->id)
                    ->get()
                    ->getRow();
                
                if (!$exists) {
                    $this->db->table('role_permissions')->insert([
                        'role_id' => $superAdminRole->id,
                        'permission_id' => $permission->id
                    ]);
                }
            }
        }
    }
}