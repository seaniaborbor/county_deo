<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SchoolSeeder extends Seeder
{
    public function run()
    {
        $schools = [
            [
                'school_name' => 'Monrovia Central High School',
                'school_type' => 'Secondary',
                'phone' => '+231-555-1234',
                'email' => 'info@monroviacentral.edu.lr',
                'address' => 'Broad Street',
                'county' => 'Montserrado',
                'district' => 'Greater Monrovia',
                'principal_name' => 'Dr. James Wilson',
                'status' => 'approved',
                'created_by' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_name' => 'Bong County Technical Institute',
                'school_type' => 'Vocational',
                'phone' => '+231-555-5678',
                'email' => 'admin@bongtech.edu.lr',
                'address' => 'Gbarnga',
                'county' => 'Bong',
                'district' => 'Gbarnga',
                'principal_name' => 'Mr. Samuel Kerkula',
                'status' => 'approved',
                'created_by' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_name' => 'Lofa United Methodist School',
                'school_type' => 'Primary',
                'phone' => '+231-555-9012',
                'email' => 'contact@lofamethodist.edu.lr',
                'address' => 'Voinjama',
                'county' => 'Lofa',
                'district' => 'Voinjama',
                'principal_name' => 'Mrs. Martha Doe',
                'status' => 'pending',
                'created_by' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];
        
        foreach ($schools as $school) {
            $exists = $this->db->table('schools')
                ->where('school_name', $school['school_name'])
                ->get()
                ->getRow();
            
            if (!$exists) {
                $this->db->table('schools')->insert($school);
            }
        }
    }
}