<?php

namespace App\Models;

use CodeIgniter\Model;

class RegistrationPermitModel extends Model
{
    protected $table = 'school_registration_permits';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'school_id',
        'academic_year_id',
        'permit_file',
        'permit_original_name',
        'description',
        'submission_date',
        'status',
        'reviewed_by',
        'review_comments'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Get permit by school and academic year
     */
    public function getBySchoolAndYear($schoolId, $academicYearId)
    {
        return $this->where('school_id', $schoolId)
                    ->where('academic_year_id', $academicYearId)
                    ->first();
    }

    /**
     * Get pending permits
     */
    public function getPendingPermits()
    {
        return $this->select('school_registration_permits.*, schools.school_name')
                    ->join('schools', 'schools.id = school_registration_permits.school_id')
                    ->where('school_registration_permits.status', 'pending')
                    ->orderBy('school_registration_permits.submission_date', 'ASC')
                    ->findAll();
    }

    /**
     * Get permits by status
     */
    public function getByStatus($status)
    {
        return $this->select('school_registration_permits.*, schools.school_name')
                    ->join('schools', 'schools.id = school_registration_permits.school_id')
                    ->where('school_registration_permits.status', $status)
                    ->orderBy('school_registration_permits.submission_date', 'DESC')
                    ->findAll();
    }

    /**
     * Get all permits with school names
     */
    public function getAllWithSchools()
    {
        return $this->select('school_registration_permits.*, schools.school_name')
                    ->join('schools', 'schools.id = school_registration_permits.school_id')
                    ->orderBy('school_registration_permits.submission_date', 'DESC')
                    ->findAll();
    }

    /**
     * Get permits by academic year
     */
    public function getByAcademicYear($academicYearId)
    {
        return $this->select('school_registration_permits.*, schools.school_name')
                    ->join('schools', 'schools.id = school_registration_permits.school_id')
                    ->where('school_registration_permits.academic_year_id', $academicYearId)
                    ->orderBy('school_registration_permits.submission_date', 'DESC')
                    ->findAll();
    }
}