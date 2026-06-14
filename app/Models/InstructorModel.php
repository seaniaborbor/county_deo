<?php

namespace App\Models;

use CodeIgniter\Model;

class InstructorModel extends Model
{
    protected $table = 'instructors';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'school_id',
        'academic_year_id',
        'full_name',
        'contact',
        'dob',
        'qualification',
        'teaching_level',
        'position',
        'citizen_id_number',
        'verification_status',
        'verified_by',
        'verified_at',
        'verification_comments'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'school_id' => 'required|numeric',
        'academic_year_id' => 'required|numeric',
        'full_name' => 'required|min_length[3]|max_length[100]',
        'contact' => 'permit_empty|max_length[100]',
        'dob' => 'permit_empty|valid_date',
        'qualification' => 'permit_empty|in_list[High School Diploma,C Certificate,AA Degree,A Degree,BSc,BA,Master Degree,PhD]',
        'teaching_level' => 'permit_empty|in_list[Early Childhood,Kindergarten,Elementary,Junior High,Senior High,Vocational]',
        'position' => 'permit_empty|in_list[Principal,Vice Principal,Dean,Registrar,Instructor]',
        'citizen_id_number' => 'permit_empty|max_length[50]'
    ];

    protected $validationMessages = [
        'full_name' => [
            'required' => 'Full name is required',
            'min_length' => 'Full name must be at least 3 characters'
        ],
        'academic_year_id' => [
            'required' => 'Academic year is required'
        ]
    ];

    /**
     * Get instructors by school
     */
    public function getBySchool($schoolId, $academicYearId = null)
    {
        $this->where('school_id', $schoolId);
        
        if ($academicYearId) {
            $this->where('academic_year_id', $academicYearId);
        }
        
        return $this->orderBy('full_name', 'ASC')->findAll();
    }

    /**
     * Get instructors by academic year
     */
    public function getByAcademicYear($academicYearId)
    {
        return $this->where('academic_year_id', $academicYearId)
                    ->orderBy('full_name', 'ASC')
                    ->findAll();
    }

    /**
     * Get instructor count by school
     */
    public function getCountBySchool($schoolId, $academicYearId = null)
    {
        $this->where('school_id', $schoolId);
        
        if ($academicYearId) {
            $this->where('academic_year_id', $academicYearId);
        }
        
        return $this->countAllResults();
    }

    /**
     * Get instructors by position
     */
    public function getByPosition($schoolId, $position, $academicYearId = null)
    {
        $this->where('school_id', $schoolId)
             ->where('position', $position);
        
        if ($academicYearId) {
            $this->where('academic_year_id', $academicYearId);
        }
        
        return $this->orderBy('full_name', 'ASC')->findAll();
    }

    /**
     * Check for duplicate instructor
     */
    public function isDuplicate($schoolId, $academicYearId, $citizenIdNumber, $fullName, $excludeId = null)
    {
        $this->where('school_id', $schoolId)
             ->where('academic_year_id', $academicYearId)
             ->groupStart()
                 ->where('citizen_id_number', $citizenIdNumber)
                 ->orWhere('full_name', $fullName)
             ->groupEnd();
        
        if ($excludeId) {
            $this->where('id !=', $excludeId);
        }
        
        return $this->countAllResults() > 0;
    }

    /**
     * Get statistics by school
     */
    public function getStatsBySchool($schoolId, $academicYearId = null)
    {
        $stats = [
            'total' => 0,
            'by_position' => [],
            'by_qualification' => [],
            'by_teaching_level' => []
        ];
        
        $instructors = $this->getBySchool($schoolId, $academicYearId);
        $stats['total'] = count($instructors);
        
        foreach ($instructors as $instructor) {
            // Count by position
            $pos = $instructor->position ?? 'Not Specified';
            if (!isset($stats['by_position'][$pos])) {
                $stats['by_position'][$pos] = 0;
            }
            $stats['by_position'][$pos]++;
            
            // Count by qualification
            $qual = $instructor->qualification ?? 'Not Specified';
            if (!isset($stats['by_qualification'][$qual])) {
                $stats['by_qualification'][$qual] = 0;
            }
            $stats['by_qualification'][$qual]++;
            
            // Count by teaching level
            $level = $instructor->teaching_level ?? 'Not Specified';
            if (!isset($stats['by_teaching_level'][$level])) {
                $stats['by_teaching_level'][$level] = 0;
            }
            $stats['by_teaching_level'][$level]++;
        }
        
        return $stats;
    }

    public function isVerified($id)
    {
        $instructor = $this->select('verification_status')->find($id);

        return $instructor && $instructor->verification_status === 'verified';
    }

    public function verify($id, $userId, $comments = null)
    {
        return $this->update($id, [
            'verification_status' => 'verified',
            'verified_by' => $userId,
            'verified_at' => date('Y-m-d H:i:s'),
            'verification_comments' => $comments ?: null,
        ]);
    }

    public function unverify($id)
    {
        return $this->update($id, [
            'verification_status' => 'pending',
            'verified_by' => null,
            'verified_at' => null,
            'verification_comments' => null,
        ]);
    }
}
