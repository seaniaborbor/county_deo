<?php

namespace App\Models;

use CodeIgniter\Model;

class AcademicYearModel extends Model
{
    protected $table = 'academic_years';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'year_name',
        'start_date',
        'end_date',
        'is_active'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'year_name' => 'required|min_length[4]|max_length[20]|is_unique[academic_years.year_name,id,{id}]',
        'start_date' => 'required|valid_date',
        'end_date' => 'required|valid_date'
    ];

    protected $validationMessages = [
        'year_name' => [
            'required' => 'Academic year name is required',
            'is_unique' => 'This academic year already exists'
        ],
        'start_date' => [
            'required' => 'Start date is required',
            'valid_date' => 'Please provide a valid start date'
        ],
        'end_date' => [
            'required' => 'End date is required',
            'valid_date' => 'Please provide a valid end date'
        ]
    ];

    /**
     * Get active academic year
     */
    public function getActiveYear()
    {
        return $this->where('is_active', 1)->first();
    }

    /**
     * Activate an academic year and deactivate all others
     */
    public function activateYear($id)
    {
        // Deactivate all years
        // Deactivate all other years (use a safe WHERE clause)
        $this->where('id !=', $id)->set('is_active', 0)->update();
        
        // Activate selected year
        return $this->update($id, ['is_active' => 1]);
    }

    /**
     * Deactivate current active year
     */
    public function deactivateYear($id)
    {
        return $this->update($id, ['is_active' => 0]);
    }

    /**
     * Check if year can be deleted (no active and no dependencies)
     */
    public function canDelete($id)
    {
        $year = $this->find($id);
        
        if (!$year) {
            return false;
        }
        
        // Cannot delete if active
        if ($year->is_active) {
            return false;
        }
        
        // Check for instructors using this year (guard if model is missing)
        $instructorCount = 0;
        if (class_exists('\App\Models\InstructorModel')) {
            $instructorModel = model('App\\Models\\InstructorModel');
            if ($instructorModel) {
                $instructorCount = $instructorModel->where('academic_year_id', $id)->countAllResults();
            }
        }
        
        if ($instructorCount > 0) {
            return false;
        }
        
        // Check for students using this year (guard if model is missing)
        $studentCount = 0;
        if (class_exists('\App\Models\StudentModel')) {
            $studentModel = model('App\\Models\\StudentModel');
            if ($studentModel) {
                $studentCount = $studentModel->where('academic_year_id', $id)->countAllResults();
            }
        }
        
        if ($studentCount > 0) {
            return false;
        }
        
        return true;
    }

    /**
     * Get academic years with stats
     */
    public function getYearsWithStats()
    {
        $years = $this->orderBy('year_name', 'DESC')->findAll();
        
        foreach ($years as $year) {
            // Get instructor count (guard if model is missing)
            $year->instructor_count = 0;
            if (class_exists('\App\Models\InstructorModel')) {
                $instructorModel = model('App\\Models\\InstructorModel');
                if ($instructorModel) {
                    $year->instructor_count = $instructorModel->where('academic_year_id', $year->id)->countAllResults();
                }
            }
            
            // Get student count (guard if model is missing)
            $year->student_count = 0;
            if (class_exists('\App\Models\StudentModel')) {
                $studentModel = model('App\\Models\\StudentModel');
                if ($studentModel) {
                    $year->student_count = $studentModel->where('academic_year_id', $year->id)->countAllResults();
                }
            }
        }
        
        return $years;
    }

    /**
     * Get dropdown options
     */
    public function getDropdownOptions()
    {
        $years = $this->orderBy('year_name', 'DESC')->findAll();
        $options = [];
        
        foreach ($years as $year) {
            $options[$year->id] = $year->year_name . ($year->is_active ? ' (Active)' : '');
        }
        
        return $options;
    }
}