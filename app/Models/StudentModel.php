<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table = 'students';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'school_id',
        'academic_year_id',
        'student_name',
        'class',
        'remark',
        'photo',
        'thumbnail',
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
        'student_name' => 'required|min_length[3]|max_length[100]',
        'class' => 'permit_empty|max_length[50]',
        'remark' => 'permit_empty|in_list[Failed,Expelled,Dropped,Not Promoted]'
    ];

    protected $validationMessages = [
        'student_name' => [
            'required' => 'Student name is required',
            'min_length' => 'Student name must be at least 3 characters'
        ],
        'academic_year_id' => [
            'required' => 'Academic year is required'
        ],
        'remark' => [
            'in_list' => 'Please select a valid remark'
        ]
    ];

    /**
     * Get students by school
     */
    public function getBySchool($schoolId, $academicYearId = null, $remark = null)
    {
        $this->where('school_id', $schoolId);
        
        if ($academicYearId) {
            $this->where('academic_year_id', $academicYearId);
        }
        
        if ($remark) {
            $this->where('remark', $remark);
        }
        
        return $this->orderBy('student_name', 'ASC')->findAll();
    }

    /**
     * Get students by academic year
     */
    public function getByAcademicYear($academicYearId)
    {
        return $this->where('academic_year_id', $academicYearId)
                    ->orderBy('student_name', 'ASC')
                    ->findAll();
    }

    /**
     * Get student count by school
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
     * Get students by remark type
     */
    public function getByRemark($schoolId, $remark, $academicYearId = null)
    {
        $this->where('school_id', $schoolId)
             ->where('remark', $remark);
        
        if ($academicYearId) {
            $this->where('academic_year_id', $academicYearId);
        }
        
        return $this->orderBy('student_name', 'ASC')->findAll();
    }

    /**
     * Check for duplicate student
     */
    public function isDuplicate($schoolId, $academicYearId, $studentName, $class = null, $excludeId = null)
    {
        $this->where('school_id', $schoolId)
             ->where('academic_year_id', $academicYearId)
             ->where('student_name', $studentName);
        
        if ($class) {
            $this->where('class', $class);
        }
        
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
            'by_remark' => [],
            'by_class' => []
        ];
        
        $students = $this->getBySchool($schoolId, $academicYearId);
        $stats['total'] = count($students);
        
        foreach ($students as $student) {
            // Count by remark
            $remark = $student->remark ?? 'Not Specified';
            if (!isset($stats['by_remark'][$remark])) {
                $stats['by_remark'][$remark] = 0;
            }
            $stats['by_remark'][$remark]++;
            
            // Count by class
            $class = $student->class ?? 'Not Specified';
            if (!isset($stats['by_class'][$class])) {
                $stats['by_class'][$class] = 0;
            }
            $stats['by_class'][$class]++;
        }
        
        return $stats;
    }

    /**
     * Search students
     */
    public function searchStudents($schoolId, $keyword, $academicYearId = null)
    {
        $this->where('school_id', $schoolId)
             ->groupStart()
                 ->like('student_name', $keyword)
                 ->orLike('class', $keyword)
             ->groupEnd();
        
        if ($academicYearId) {
            $this->where('academic_year_id', $academicYearId);
        }
        
        return $this->orderBy('student_name', 'ASC')->findAll();
    }

    /**
     * Get students for public verification
     */
    public function getForVerification($schoolId, $academicYearId, $search = null)
    {
        $this->select('students.*, schools.school_name')
             ->join('schools', 'schools.id = students.school_id')
             ->where('students.school_id', $schoolId)
             ->where('students.academic_year_id', $academicYearId);
        
        if ($search) {
            $this->groupStart()
                 ->like('students.student_name', $search)
                 ->orLike('students.class', $search)
             ->groupEnd();
        }
        
        return $this->orderBy('students.student_name', 'ASC')->findAll();
    }

    public function isVerified($id)
    {
        $student = $this->select('verification_status')->find($id);

        return $student && $student->verification_status === 'verified';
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
