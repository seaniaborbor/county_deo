<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\SchoolModel;
use App\Models\InstructorModel;
use App\Models\StudentModel;
use App\Models\AcademicYearModel;

class StatsController extends BaseController
{
    public function index()
    {
        $schoolModel = new SchoolModel();
        $instructorModel = new InstructorModel();
        $studentModel = new StudentModel();
        $academicYearModel = new AcademicYearModel();
        
        $activeYear = $academicYearModel->getActiveYear();
        
        return $this->response->setJSON([
            'schools' => $schoolModel->countAllResults(),
            'instructors' => $instructorModel->countAllResults(),
            'students' => $studentModel->countAllResults(),
            'active_year' => $activeYear ? $activeYear->year_name : 'None'
        ]);
    }
}