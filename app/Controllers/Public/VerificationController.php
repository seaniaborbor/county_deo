<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\SchoolModel;
use App\Models\AcademicYearModel;
use App\Models\StudentModel;

class VerificationController extends BaseController
{
    protected $schoolModel;
    protected $academicYearModel;
    protected $studentModel;
    
    public function __construct()
    {
        $this->schoolModel = new SchoolModel();
        $this->academicYearModel = new AcademicYearModel();
        $this->studentModel = new StudentModel();
    }
    
    /**
     * Display verification page
     */
    public function index()
    {
        // Check if public verification is enabled
        $settingModel = model('App\Models\SettingModel');
        $verificationEnabled = $settingModel->getSetting('public_verification_enabled', true);
        
        if (!$verificationEnabled) {
            return view('public/verification_disabled');
        }
        
        // Regenerate CSRF token for new form
        $this->regenerateCSRFToken();
        
        $data = [
            'title' => 'Student Verification',
            'page_title' => 'Verify Student Status',
            'schools' => $this->schoolModel->getApprovedSchools(),
            'academic_years' => $this->academicYearModel->findAll(),
            'selected_school' => null,
            'selected_year' => null,
            'students' => null,
            'search_results' => null
        ];
        
        return view('public/verification/index', $data);
    }
    
    /**
     * Search verification results
     */
    public function search()
    {
        // Check if public verification is enabled
        $settingModel = model('App\Models\SettingModel');
        $verificationEnabled = $settingModel->getSetting('public_verification_enabled', true);
        
        if (!$verificationEnabled) {
            return view('public/verification_disabled');
        }
        
        $rules = [
            'school_id' => 'required|numeric',
            'academic_year_id' => 'required|numeric'
        ];
        
        if (!$this->validate($rules)) {
            // Regenerate CSRF token for the form
            $this->regenerateCSRFToken();
            
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $schoolId = $this->request->getPost('school_id');
        $academicYearId = $this->request->getPost('academic_year_id');
        $search = $this->request->getPost('search');
        
        // Get school and academic year info
        $school = $this->schoolModel->find($schoolId);
        $academicYear = $this->academicYearModel->find($academicYearId);
        
        if (!$school || $school->status != 'approved') {
            // Regenerate CSRF token for the form
            $this->regenerateCSRFToken();
            
            return redirect()->back()
                ->with('error', 'Invalid school selected.')
                ->withInput();
        }
        
        if (!$academicYear) {
            // Regenerate CSRF token for the form
            $this->regenerateCSRFToken();
            
            return redirect()->back()
                ->with('error', 'Invalid academic year selected.')
                ->withInput();
        }
        
        // Get students for verification
        $students = $this->studentModel->getForVerification($schoolId, $academicYearId, $search);
        
        // Store results in flashdata to survive refresh
        $this->session->setFlashdata('verification_results', [
            'school_name' => $school->school_name,
            'year_name' => $academicYear->year_name,
            'students' => $students,
            'total_count' => count($students),
            'search' => $search,
            'school_id' => $schoolId,
            'year_id' => $academicYearId
        ]);
        
        // Regenerate CSRF token for new session
        $this->regenerateCSRFToken();
        
        // Redirect to results page with GET
        return redirect()->to('/verification/results');
    }
    
    /**
     * Display results after search (GET request - safe for refresh)
     */
    public function results()
    {
        // Check if public verification is enabled
        $settingModel = model('App\Models\SettingModel');
        $verificationEnabled = $settingModel->getSetting('public_verification_enabled', true);
        
        if (!$verificationEnabled) {
            return view('public/verification_disabled');
        }
        
        // Get results from flashdata
        $results = $this->session->getFlashdata('verification_results');
        
        if (!$results) {
            return redirect()->to('/verification')->with('error', 'No search results found. Please try again.');
        }
        
        $data = [
            'title' => 'Verification Results',
            'page_title' => 'Student Verification Results',
            'schools' => $this->schoolModel->getApprovedSchools(),
            'academic_years' => $this->academicYearModel->findAll(),
            'selected_school' => $results['school_id'],
            'selected_year' => $results['year_id'],
            'selected_school_name' => $results['school_name'],
            'selected_year_name' => $results['year_name'],
            'students' => $results['students'],
            'search' => $results['search'] ?? null,
            'total_count' => $results['total_count']
        ];
        
        return view('public/verification/results', $data);
    }
    
    /**
     * Verify single student by ID (for direct link)
     */
    public function verify($id = null)
    {
        $student = $this->studentModel->select('students.*, schools.school_name')
            ->join('schools', 'schools.id = students.school_id')
            ->where('students.id', $id)
            ->first();
        
        if (!$student) {
            return redirect()->to('/verification')
                ->with('error', 'Student record not found.');
        }
        
        $data = [
            'title' => 'Student Verification',
            'page_title' => 'Student Details',
            'student' => $student
        ];
        
        return view('public/verification/verify', $data);
    }
    
    /**
     * Download verification certificate
     */
    public function certificate($id = null)
    {
        $student = $this->studentModel->select('students.*, schools.school_name, schools.district, schools.county')
            ->join('schools', 'schools.id = students.school_id')
            ->where('students.id', $id)
            ->first();
        
        if (!$student) {
            return redirect()->to('/verification')
                ->with('error', 'Student record not found.');
        }
        
        $data = [
            'student' => $student,
            'verification_date' => date('d F Y'),
            'verification_number' => 'DEO-VER-' . str_pad($student->id, 8, '0', STR_PAD_LEFT)
        ];
        
        return view('public/verification/certificate', $data);
    }
    
    /**
     * Regenerate CSRF token
     */
    private function regenerateCSRFToken()
    {
        $security = \Config\Services::security();
        $security->generateHash();
    }
}