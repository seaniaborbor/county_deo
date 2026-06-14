<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'role_name' => 'super_admin',
                'role_description' => 'DEO Super Administrator - Full system access',
                'is_system' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'role_name' => 'school_admin',
                'role_description' => 'School Administrator - Manage their own school',
                'is_system' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'role_name' => 'public',
                'role_description' => 'Public User - View only public pages',
                'is_system' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];
        
        $builder = $this->db->table('roles');
        foreach ($data as $row) {
            $existing = $builder->where('role_name', $row['role_name'])->get()->getRow();
            if ($existing) {
                $builder->where('role_name', $row['role_name'])->update($row);
            } else {
                $builder->insert($row);
            }
        }
    }
}