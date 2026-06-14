<?php

namespace App\Controllers\School;

use App\Controllers\BaseController;
use App\Models\InstructorModel;
use App\Models\StudentModel;
use App\Models\AcademicYearModel;
use App\Models\SchoolModel;
use App\Services\AuditService;

class ReportController extends BaseController
{
    protected $instructorModel;
    protected $studentModel;
    protected $academicYearModel;
    protected $schoolModel;
    protected $auditService;
    
    public function __construct()
    {
        $this->instructorModel = new InstructorModel();
        $this->studentModel = new StudentModel();
        $this->academicYearModel = new AcademicYearModel();
        $this->schoolModel = new SchoolModel();
        $this->auditService = new AuditService();
    }
    
    /**
     * School Report Dashboard
     */
    public function index()
    {
        $schoolId = session('school_id');
        $school = $this->schoolModel->find($schoolId);
        $activeYear = $this->academicYearModel->getActiveYear();
        
        $data = [
            'title' => 'School Reports',
            'page_title' => 'Report Center',
            'school' => $school,
            'academic_years' => $this->academicYearModel->findAll(),
            'active_year' => $activeYear,
            'total_instructors' => $this->instructorModel->getCountBySchool($schoolId),
            'total_students' => $this->studentModel->getCountBySchool($schoolId)
        ];
        
        return view('school/reports/index', $data);
    }
    
    /**
     * Instructors Report for School
     */
    public function instructors()
    {
        $schoolId = session('school_id');
        $academicYearId = $this->request->getGet('academic_year_id');
        $format = $this->request->getGet('format') ?? 'html';
        
        $instructors = $this->instructorModel->getBySchool($schoolId, $academicYearId);
        $stats = $this->instructorModel->getStatsBySchool($schoolId, $academicYearId);
        
        $academicYear = null;
        if ($academicYearId) {
            $academicYear = $this->academicYearModel->find($academicYearId);
        }
        
        $data = [
            'title' => 'Instructors Report',
            'report_title' => 'Instructors Report',
            'instructors' => $instructors,
            'stats' => $stats,
            'academic_year' => $academicYear,
            'generated_date' => date('d F Y h:i A'),
            'academic_years' => $this->academicYearModel->findAll(),
            'selected_year' => $academicYearId
        ];
        
        $this->auditService->logExport('report', 'Exported school instructors report');
        
        return view('school/reports/instructors', $data);
    }
    
    /**
     * Students Report for School
     */
    public function students()
    {
        $schoolId = session('school_id');
        $academicYearId = $this->request->getGet('academic_year_id');
        $remark = $this->request->getGet('remark');
        $format = $this->request->getGet('format') ?? 'html';
        
        $students = $this->studentModel->getBySchool($schoolId, $academicYearId, $remark);
        $stats = $this->studentModel->getStatsBySchool($schoolId, $academicYearId);
        
        $academicYear = null;
        if ($academicYearId) {
            $academicYear = $this->academicYearModel->find($academicYearId);
        }
        
        $data = [
            'title' => 'Students Report',
            'report_title' => 'Non-Promoted Students Report',
            'students' => $students,
            'stats' => $stats,
            'academic_year' => $academicYear,
            'remark' => $remark,
            'generated_date' => date('d F Y h:i A'),
            'academic_years' => $this->academicYearModel->findAll(),
            'remarks' => ['Failed', 'Expelled', 'Dropped', 'Not Promoted'],
            'selected_year' => $academicYearId,
            'selected_remark' => $remark
        ];
        
        $this->auditService->logExport('report', 'Exported school students report');
        
        return view('school/reports/students', $data);
    }
    
    /**
     * School Summary Report
     */
    public function summary()
    {
        $schoolId = session('school_id');
        $school = $this->schoolModel->find($schoolId);
        $academicYearId = $this->request->getGet('academic_year_id');
        
        $academicYear = null;
        if ($academicYearId) {
            $academicYear = $this->academicYearModel->find($academicYearId);
        } else {
            $academicYear = $this->academicYearModel->getActiveYear();
            if ($academicYear) {
                $academicYearId = $academicYear->id;
            }
        }
        
        $instructors = $this->instructorModel->getBySchool($schoolId, $academicYearId);
        $students = $this->studentModel->getBySchool($schoolId, $academicYearId);
        $studentStats = $this->studentModel->getStatsBySchool($schoolId, $academicYearId);
        
        $data = [
            'title' => 'School Summary',
            'report_title' => 'School Summary Report',
            'school' => $school,
            'academic_year' => $academicYear,
            'instructors' => $instructors,
            'students' => $students,
            'student_stats' => $studentStats,
            'instructor_count' => count($instructors),
            'student_count' => count($students),
            'generated_date' => date('d F Y h:i A'),
            'academic_years' => $this->academicYearModel->findAll(),
            'selected_year' => $academicYearId
        ];
        
        $this->auditService->logExport('report', 'Exported school summary report');
        
        return view('school/reports/summary', $data);
    }
}