<?php

namespace App\Models;

use CodeIgniter\Model;

class SchoolReportModel extends Model
{
    protected $table = 'school_reports';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'school_id',
        'academic_year_id',
        'total_male_students',
        'total_female_students',
        'total_students',
        'dropout_male',
        'dropout_female',
        'total_dropout',
        'total_promoted',
        'total_failed',
        'additional_notes',
        'submission_date',
        'status',
        'reviewed_by',
        'review_comments',
        'reviewed_at'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Get report by school and academic year
     */
    public function getBySchoolAndYear($schoolId, $academicYearId)
    {
        return $this->where('school_id', $schoolId)
                    ->where('academic_year_id', $academicYearId)
                    ->first();
    }

    /**
     * Get reports by academic year
     */
    public function getByAcademicYear($academicYearId)
    {
        return $this->select('school_reports.*, schools.school_name')
                    ->join('schools', 'schools.id = school_reports.school_id')
                    ->where('school_reports.academic_year_id', $academicYearId)
                    ->orderBy('school_reports.submission_date', 'DESC')
                    ->findAll();
    }

    /**
     * Get pending reports
     */
    public function getPendingReports()
    {
        return $this->select('school_reports.*, schools.school_name')
                    ->join('schools', 'schools.id = school_reports.school_id')
                    ->where('school_reports.status', 'pending')
                    ->orderBy('school_reports.submission_date', 'ASC')
                    ->findAll();
    }

    /**
     * Get reports by status
     */
    public function getByStatus($status)
    {
        return $this->select('school_reports.*, schools.school_name')
                    ->join('schools', 'schools.id = school_reports.school_id')
                    ->where('school_reports.status', $status)
                    ->orderBy('school_reports.submission_date', 'DESC')
                    ->findAll();
    }

    /**
     * Get all reports with school names
     */
    public function getAllWithSchools()
    {
        return $this->select('school_reports.*, schools.school_name')
                    ->join('schools', 'schools.id = school_reports.school_id')
                    ->orderBy('school_reports.submission_date', 'DESC')
                    ->findAll();
    }

    /**
     * Get submission statistics
     */
    public function getSubmissionStats($academicYearId = null)
    {
        $builder = $this->select('school_reports.status, COUNT(*) as total');
        
        if ($academicYearId) {
            $builder->where('school_reports.academic_year_id', $academicYearId);
        }
        
        return $builder->groupBy('school_reports.status')->findAll();
    }
}