<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SchoolModel;
use App\Models\InstructorModel;
use App\Models\StudentModel;
use App\Models\AcademicYearModel;
use App\Services\AuditService;
use App\Libraries\PdfGenerator;
use App\Libraries\ExcelGenerator;

class ReportController extends BaseController
{
    protected $schoolModel;
    protected $instructorModel;
    protected $studentModel;
    protected $academicYearModel;
    protected $auditService;
    
    public function __construct()
    {
        $this->schoolModel = new SchoolModel();
        $this->instructorModel = new InstructorModel();
        $this->studentModel = new StudentModel();
        $this->academicYearModel = new AcademicYearModel();
        $this->auditService = new AuditService();
    }
    
    /**
     * Report Dashboard
     */
    public function index()
    {
        $data = [
            'title' => 'Reports',
            'page_title' => 'Report Center',
            'schools' => $this->schoolModel->getApprovedSchools(),
            'academic_years' => $this->academicYearModel->findAll(),
            'total_schools' => $this->schoolModel->countAllResults(),
            'total_instructors' => $this->instructorModel->countAllResults(),
            'total_students' => $this->studentModel->countAllResults(),
            'active_year' => $this->academicYearModel->getActiveYear()
        ];
        
        return view('admin/reports/index', $data);
    }
    
    /**
     * Schools Report
     */
    public function schools()
    {
        $status = $this->request->getGet('status');
        $format = $this->request->getGet('format') ?? 'html';
        
        $schools = $this->schoolModel->getSchoolsByStatus($status);
        
        $data = [
            'title' => 'Schools Report',
            'report_title' => 'Schools Report',
            'schools' => $schools,
            'status' => $status,
            'generated_date' => date('d F Y h:i A'),
            'total_records' => count($schools)
        ];
        
        $this->auditService->logExport('report', 'Exported schools report');
        
        switch ($format) {
            case 'pdf':
                return $this->exportToPdf('admin/reports/schools_pdf', $data, 'schools_report.pdf');
            case 'excel':
                return $this->exportToExcel($schools, 'schools_report');
            case 'csv':
                return $this->exportToCsv($schools, 'schools_report');
            default:
                return view('admin/reports/schools', $data);
        }
    }
    
    /**
     * Instructors Report
     */
    public function instructors()
    {
        $schoolId = $this->request->getGet('school_id');
        $academicYearId = $this->request->getGet('academic_year_id');
        $format = $this->request->getGet('format') ?? 'html';
        
        $instructors = $this->instructorModel->getBySchool($schoolId, $academicYearId);
        
        $school = null;
        if ($schoolId) {
            $school = $this->schoolModel->find($schoolId);
        }
        
        $academicYear = null;
        if ($academicYearId) {
            $academicYear = $this->academicYearModel->find($academicYearId);
        }
        
        $data = [
            'title' => 'Instructors Report',
            'report_title' => 'Instructors Report',
            'instructors' => $instructors,
            'school' => $school,
            'academic_year' => $academicYear,
            'generated_date' => date('d F Y h:i A'),
            'total_records' => count($instructors),
            'schools' => $this->schoolModel->getApprovedSchools(),
            'academic_years' => $this->academicYearModel->findAll(),
            'selected_school' => $schoolId,
            'selected_year' => $academicYearId
        ];
        
        $this->auditService->logExport('report', 'Exported instructors report');
        
        switch ($format) {
            case 'pdf':
                return $this->exportToPdf('admin/reports/instructors_pdf', $data, 'instructors_report.pdf');
            case 'excel':
                return $this->exportToExcel($instructors, 'instructors_report');
            case 'csv':
                return $this->exportToCsv($instructors, 'instructors_report');
            default:
                return view('admin/reports/instructors', $data);
        }
    }
    
    /**
     * Students Report
     */
    public function students()
    {
        $schoolId = $this->request->getGet('school_id');
        $academicYearId = $this->request->getGet('academic_year_id');
        $remark = $this->request->getGet('remark');
        $format = $this->request->getGet('format') ?? 'html';
        
        $students = $this->studentModel->getBySchool($schoolId, $academicYearId, $remark);
        
        $school = null;
        if ($schoolId) {
            $school = $this->schoolModel->find($schoolId);
        }
        
        $academicYear = null;
        if ($academicYearId) {
            $academicYear = $this->academicYearModel->find($academicYearId);
        }
        
        $stats = $this->studentModel->getStatsBySchool($schoolId, $academicYearId);
        
        $data = [
            'title' => 'Students Report',
            'report_title' => 'Non-Promoted Students Report',
            'students' => $students,
            'school' => $school,
            'academic_year' => $academicYear,
            'remark' => $remark,
            'stats' => $stats,
            'generated_date' => date('d F Y h:i A'),
            'total_records' => count($students),
            'schools' => $this->schoolModel->getApprovedSchools(),
            'academic_years' => $this->academicYearModel->findAll(),
            'remarks' => ['Failed', 'Expelled', 'Dropped', 'Not Promoted'],
            'selected_school' => $schoolId,
            'selected_year' => $academicYearId,
            'selected_remark' => $remark
        ];
        
        $this->auditService->logExport('report', 'Exported students report');
        
        switch ($format) {
            case 'pdf':
                return $this->exportToPdf('admin/reports/students_pdf', $data, 'students_report.pdf');
            case 'excel':
                return $this->exportToExcel($students, 'students_report');
            case 'csv':
                return $this->exportToCsv($students, 'students_report');
            default:
                return view('admin/reports/students', $data);
        }
    }

    public function verifyInstructor($id = null)
    {
        $instructor = $this->instructorModel->find($id);

        if (!$instructor) {
            return $this->response->setJSON(['success' => false, 'message' => 'Instructor not found.']);
        }

        if ($this->instructorModel->verify($id, session('user_id'), $this->request->getPost('comments'))) {
            $this->auditService->logUpdate('instructor_verification', $id, 'Verified instructor: ' . $instructor->full_name);
            return $this->response->setJSON(['success' => true, 'message' => 'Instructor verified successfully.']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to verify instructor.']);
    }

    public function unverifyInstructor($id = null)
    {
        $instructor = $this->instructorModel->find($id);

        if (!$instructor) {
            return $this->response->setJSON(['success' => false, 'message' => 'Instructor not found.']);
        }

        if ($this->instructorModel->unverify($id)) {
            $this->auditService->logUpdate('instructor_verification', $id, 'Reopened instructor: ' . $instructor->full_name);
            return $this->response->setJSON(['success' => true, 'message' => 'Instructor reopened for school edits.']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to reopen instructor.']);
    }

    public function verifyStudent($id = null)
    {
        $student = $this->studentModel->find($id);

        if (!$student) {
            return $this->response->setJSON(['success' => false, 'message' => 'Student not found.']);
        }

        if ($this->studentModel->verify($id, session('user_id'), $this->request->getPost('comments'))) {
            $this->auditService->logUpdate('student_verification', $id, 'Verified student: ' . $student->student_name);
            return $this->response->setJSON(['success' => true, 'message' => 'Student verified successfully.']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to verify student.']);
    }

    public function unverifyStudent($id = null)
    {
        $student = $this->studentModel->find($id);

        if (!$student) {
            return $this->response->setJSON(['success' => false, 'message' => 'Student not found.']);
        }

        if ($this->studentModel->unverify($id)) {
            $this->auditService->logUpdate('student_verification', $id, 'Reopened student: ' . $student->student_name);
            return $this->response->setJSON(['success' => true, 'message' => 'Student reopened for school edits.']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to reopen student.']);
    }
    
    /**
     * School Summary Report
     */
    public function schoolSummary($id = null)
    {
        $school = $this->schoolModel->find($id);
        
        if (!$school) {
            return redirect()->to('/admin/reports')
                ->with('error', 'School not found.');
        }
        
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
        
        $instructors = $this->instructorModel->getBySchool($id, $academicYearId);
        $students = $this->studentModel->getBySchool($id, $academicYearId);
        $studentStats = $this->studentModel->getStatsBySchool($id, $academicYearId);
        
        $data = [
            'title' => 'School Summary Report',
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
        
        $this->auditService->logExport('report', 'Exported school summary for: ' . $school->school_name);
        
        return view('admin/reports/school_summary', $data);
    }
    
    /**
     * Export to PDF
     */
    private function exportToPdf($view, $data, $filename)
    {
        $html = view($view, $data);
        
        $pdf = new PdfGenerator();
        $pdf->setPaper('A4', 'portrait');
        $pdf->setTitle($data['report_title']);
        $pdf->setAuthor('DEO School Management System');
        
        return $pdf->generate($html, $filename);
    }
    
    /**
     * Export to Excel
     */
    private function exportToExcel($data, $filename)
    {
        $excel = new ExcelGenerator();
        return $excel->generate($data, $filename);
    }
    
    /**
     * Export to CSV
     */
    private function exportToCsv($data, $filename)
    {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // Add headers based on data type
        if (!empty($data)) {
            $firstItem = (array) $data[0];
            fputcsv($output, array_keys($firstItem));
            
            foreach ($data as $row) {
                fputcsv($output, (array) $row);
            }
        }
        
        fclose($output);
        exit();
    }
}
