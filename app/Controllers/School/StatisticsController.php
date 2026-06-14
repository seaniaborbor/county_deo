<?php

namespace App\Controllers\School;

use App\Controllers\BaseController;
use App\Models\SchoolReportModel;
use App\Models\RegistrationPermitModel;
use App\Models\AcademicYearModel;
use App\Models\SchoolModel;
use App\Services\AuditService;

class StatisticsController extends BaseController
{
    protected $reportModel;
    protected $permitModel;
    protected $academicYearModel;
    protected $schoolModel;
    protected $auditService;
    
    public function __construct()
    {
        $this->reportModel = new SchoolReportModel();
        $this->permitModel = new RegistrationPermitModel();
        $this->academicYearModel = new AcademicYearModel();
        $this->schoolModel = new SchoolModel();
        $this->auditService = new AuditService();
    }
    
    /**
     * Registration Permit Form
     */
    public function permit()
    {
        $schoolId = session('school_id');
        $activeYear = $this->academicYearModel->getActiveYear();
        
        if (!$activeYear) {
            return redirect()->to('/school/dashboard')
                ->with('error', 'No active academic year found. Please contact DEO.');
        }
        
        // Check if permit already submitted
        $existingPermit = $this->permitModel->getBySchoolAndYear($schoolId, $activeYear->id);
        
        $data = [
            'title' => 'Registration Permit',
            'page_title' => 'Submit Registration Permit',
            'academic_year' => $activeYear,
            'existing_permit' => $existingPermit
        ];
        
        return view('school/statistics/permit', $data);
    }
    
    /**
     * Submit Registration Permit
     */
    public function submitPermit()
    {
        $schoolId = session('school_id');
        $activeYear = $this->academicYearModel->getActiveYear();
        
        if (!$activeYear) {
            return redirect()->back()->with('error', 'No active academic year found.');
        }
        
        $rules = [
            'description' => 'required|min_length[50]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $file = $this->request->getFile('permit_file');
        
        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'Please upload a valid PDF file.');
        }
        
        if ($file->getExtension() != 'pdf') {
            return redirect()->back()->with('error', 'Only PDF files are allowed.');
        }
        
        if ($file->getSize() > 5242880) { // 5MB
            return redirect()->back()->with('error', 'File size exceeds 5MB limit.');
        }
        
        // Check if permit already exists
        $existing = $this->permitModel->getBySchoolAndYear($schoolId, $activeYear->id);
        
        $uploadPath = FCPATH . 'assets/uploads/permits/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }
        
        $newName = 'permit_' . $schoolId . '_' . $activeYear->id . '_' . time() . '.pdf';
        $file->move($uploadPath, $newName);
        
        $data = [
            'school_id' => $schoolId,
            'academic_year_id' => $activeYear->id,
            'permit_file' => $newName,
            'permit_original_name' => $file->getClientName(),
            'description' => $this->request->getPost('description'),
            'submission_date' => date('Y-m-d'),
            'status' => 'pending'
        ];
        
        if ($existing) {
            if ($existing->status == 'approved') {
                return redirect()->back()->with('error', 'Cannot update permit after DEO has approved it.');
            }
            // Delete old file
            if (file_exists($uploadPath . $existing->permit_file)) {
                unlink($uploadPath . $existing->permit_file);
            }
            $this->permitModel->update($existing->id, $data);
            $message = 'Registration permit updated successfully.';
        } else {
            $this->permitModel->insert($data);
            $message = 'Registration permit submitted successfully.';
        }
        
        $this->auditService->logCreate('permit', $schoolId, 'Submitted registration permit for ' . $activeYear->year_name);
        
        return redirect()->to('/school/statistics/permit')
            ->with('success', $message);
    }
    
    /**
     * Annual Statistics Form
     */
    public function statistics()
    {
        $schoolId = session('school_id');
        $activeYear = $this->academicYearModel->getActiveYear();
        
        if (!$activeYear) {
            return redirect()->to('/school/dashboard')
                ->with('error', 'No active academic year found. Please contact DEO.');
        }
        
        // Check if report already submitted
        $existingReport = $this->reportModel->getBySchoolAndYear($schoolId, $activeYear->id);
        
        $data = [
            'title' => 'Annual Statistics',
            'page_title' => 'Submit Annual School Statistics',
            'academic_year' => $activeYear,
            'existing_report' => $existingReport
        ];
        
        return view('school/statistics/statistics', $data);
    }
    
    /**
     * Submit Annual Statistics
     */
    public function submitStatistics()
    {
        $schoolId = session('school_id');
        $activeYear = $this->academicYearModel->getActiveYear();
        
        if (!$activeYear) {
            return redirect()->back()->with('error', 'No active academic year found.');
        }
        
        $rules = [
            'total_male_students' => 'required|numeric|greater_than_equal_to[0]',
            'total_female_students' => 'required|numeric|greater_than_equal_to[0]',
            'dropout_male' => 'required|numeric|greater_than_equal_to[0]',
            'dropout_female' => 'required|numeric|greater_than_equal_to[0]',
            'total_promoted' => 'required|numeric|greater_than_equal_to[0]',
            'total_failed' => 'required|numeric|greater_than_equal_to[0]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $totalMale = (int)$this->request->getPost('total_male_students');
        $totalFemale = (int)$this->request->getPost('total_female_students');
        $totalStudents = $totalMale + $totalFemale;
        
        $dropoutMale = (int)$this->request->getPost('dropout_male');
        $dropoutFemale = (int)$this->request->getPost('dropout_female');
        $totalDropout = $dropoutMale + $dropoutFemale;
        
        $totalPromoted = (int)$this->request->getPost('total_promoted');
        $totalFailed = (int)$this->request->getPost('total_failed');
        
        // Validation checks
        if ($totalDropout > $totalStudents) {
            return redirect()->back()->with('error', 'Dropout count cannot exceed total students.');
        }
        
        if (($totalPromoted + $totalFailed) > $totalStudents) {
            return redirect()->back()->with('error', 'Promoted and failed students cannot exceed total students.');
        }
        
        $existingReport = $this->reportModel->getBySchoolAndYear($schoolId, $activeYear->id);
        
        $data = [
            'school_id' => $schoolId,
            'academic_year_id' => $activeYear->id,
            'total_male_students' => $totalMale,
            'total_female_students' => $totalFemale,
            'total_students' => $totalStudents,
            'dropout_male' => $dropoutMale,
            'dropout_female' => $dropoutFemale,
            'total_dropout' => $totalDropout,
            'total_promoted' => $totalPromoted,
            'total_failed' => $totalFailed,
            'additional_notes' => $this->request->getPost('additional_notes'),
            'submission_date' => date('Y-m-d'),
            'status' => 'pending'
        ];
        
        if ($existingReport) {
            if ($existingReport->status == 'approved') {
                return redirect()->back()->with('error', 'Cannot update statistics after DEO has approved them.');
            }
            $this->reportModel->update($existingReport->id, $data);
            $message = 'Annual statistics updated successfully.';
        } else {
            $this->reportModel->insert($data);
            $message = 'Annual statistics submitted successfully.';
        }
        
        $this->auditService->logCreate('statistics', $schoolId, 'Submitted annual statistics for ' . $activeYear->year_name);
        
        return redirect()->to('/school/statistics/statistics')
            ->with('success', $message);
    }
}