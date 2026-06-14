<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Check if admin already exists
        $existingAdmin = $this->db->table('users')
            ->where('email', 'admin@deo.gov.lr')
            ->get()
            ->getRow();
        
        if (!$existingAdmin) {
            // Create super admin user
            $this->db->table('users')->insert([
                'email' => 'admin@deo.gov.lr',
                'username' => 'deoadmin',
                'password_hash' => password_hash('Admin@123', PASSWORD_DEFAULT),
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            
            $userId = $this->db->insertID();
            
            // Get super admin role
            $superAdminRole = $this->db->table('roles')->where('role_name', 'super_admin')->get()->getRow();
            
            if ($superAdminRole) {
                // Check if assignment already exists
                $exists = $this->db->table('user_roles')
                    ->where('user_id', $userId)
                    ->where('role_id', $superAdminRole->id)
                    ->get()
                    ->getRow();
                
                if (!$exists) {
                    $this->db->table('user_roles')->insert([
                        'user_id' => $userId,
                        'role_id' => $superAdminRole->id,
                        'school_id' => null
                    ]);
                }
            }
        }
    }
}