<?php

namespace App\Controllers\School;

use App\Controllers\BaseController;
use App\Models\InstructorModel;
use App\Models\SchoolReportModel;
use App\Models\AcademicYearModel;
use App\Services\AuditService;

class InstructorController extends BaseController
{
    protected $instructorModel;
    protected $academicYearModel;
    protected $auditService;
    
    public function __construct()
    {
        $this->instructorModel = new InstructorModel();
        $this->academicYearModel = new AcademicYearModel();
        $this->auditService = new AuditService();
    }
    
    /**
     * Display list of instructors
     */
    public function index()
    {
        $schoolId = session('school_id');
        $academicYearId = $this->request->getGet('academic_year');
        
        if (!$academicYearId) {
            $activeYear = $this->academicYearModel->getActiveYear();
            $academicYearId = $activeYear ? $activeYear->id : null;
        }
        
        $instructors = $this->instructorModel->getBySchool($schoolId, $academicYearId);
        $stats = $this->instructorModel->getStatsBySchool($schoolId, $academicYearId);
        
        $data = [
            'title' => 'Instructors',
            'page_title' => 'Manage Instructors',
            'instructors' => $instructors,
            'stats' => $stats,
            'academic_years' => $this->academicYearModel->findAll(),
            'current_academic_year' => $academicYearId
        ];
        
        return view('school/instructors/index', $data);
    }
    
    /**
     * Show create form
     */
    public function create()
    {
        $schoolId = session('school_id');
        $activeYear = $this->academicYearModel->getActiveYear();
        
        if (!$activeYear) {
            return redirect()->to('/school/instructors')
                ->with('error', 'Please activate an academic year first.');
        }
        
        $data = [
            'title' => 'Add Instructor',
            'page_title' => 'Add New Instructor',
            'academic_years' => $this->academicYearModel->findAll(),
            'qualifications' => ['High School Diploma', 'C Certificate', 'AA Degree', 'A Degree', 'BSc', 'BA', 'Master Degree', 'PhD'],
            'teaching_levels' => ['Early Childhood', 'Kindergarten', 'Elementary', 'Junior High', 'Senior High', 'Vocational'],
            'positions' => ['Principal', 'Vice Principal', 'Dean', 'Registrar', 'Instructor']
        ];
        
        return view('school/instructors/create', $data);
    }
    
    /**
     * Store new instructor
     */
    public function store()
    {
        $schoolId = session('school_id');
        
        $rules = [
            'full_name' => 'required|min_length[3]|max_length[100]',
            'academic_year_id' => 'required|numeric',
            'position' => 'permit_empty',
            'contact' => 'permit_empty|max_length[100]',
            'qualification' => 'permit_empty',
            'teaching_level' => 'permit_empty',
            'citizen_id_number' => 'permit_empty|max_length[50]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $academicYearId = $this->request->getPost('academic_year_id');
        $citizenIdNumber = $this->request->getPost('citizen_id_number');
        $fullName = $this->request->getPost('full_name');
        
        // Check for duplicate
        if ($this->instructorModel->isDuplicate($schoolId, $academicYearId, $citizenIdNumber, $fullName)) {
            return redirect()->back()
                ->with('error', 'An instructor with this name or citizen ID already exists for this academic year.')
                ->withInput();
        }
        
        $data = [
            'school_id' => $schoolId,
            'academic_year_id' => $academicYearId,
            'full_name' => $fullName,
            'contact' => $this->request->getPost('contact') ?: null,
            'dob' => $this->request->getPost('dob') ?: null,
            'qualification' => $this->request->getPost('qualification') ?: null,
            'teaching_level' => $this->request->getPost('teaching_level') ?: null,
            'position' => $this->request->getPost('position') ?: null,
            'citizen_id_number' => $citizenIdNumber ?: null
        ];
        
        if ($this->instructorModel->insert($data)) {
            $id = $this->instructorModel->getInsertID();
            
            $this->auditService->logCreate('instructor', $id, 'Added instructor: ' . $fullName);
            
            return redirect()->to('/school/instructors')
                ->with('success', 'Instructor added successfully.');
        } else {
            return redirect()->back()
                ->with('error', 'Failed to add instructor.')
                ->withInput();
        }
    }
    
    /**
     * Show edit form
     */
    public function edit($id = null)
    {
        $schoolId = session('school_id');
        $instructor = $this->instructorModel->find($id);
        
        if (!$instructor || $instructor->school_id != $schoolId) {
            return redirect()->to('/school/instructors')
                ->with('error', 'Instructor not found.');
        }

        if ($this->isVerified($instructor)) {
            return redirect()->to('/school/instructors')
                ->with('error', 'This instructor has been verified by DEO and cannot be modified.');
        }
        
        // Prevent editing if school's report for this academic year is approved
        $reportModel = new SchoolReportModel();
        $approvedReport = $reportModel->where('school_id', $schoolId)
                                     ->where('academic_year_id', $instructor->academic_year_id)
                                     ->where('status', 'approved')
                                     ->first();

        if ($approvedReport) {
            return redirect()->to('/school/instructors')
                ->with('error', 'Cannot edit instructor after DEO has approved the report for this academic year.');
        }

        $data = [
            'title' => 'Edit Instructor',
            'page_title' => 'Edit Instructor Information',
            'instructor' => $instructor,
            'academic_years' => $this->academicYearModel->findAll(),
            'qualifications' => ['High School Diploma', 'C Certificate', 'AA Degree', 'A Degree', 'BSc', 'BA', 'Master Degree', 'PhD'],
            'teaching_levels' => ['Early Childhood', 'Kindergarten', 'Elementary', 'Junior High', 'Senior High', 'Vocational'],
            'positions' => ['Principal', 'Vice Principal', 'Dean', 'Registrar', 'Instructor']
        ];
        
        return view('school/instructors/edit', $data);
    }
    
    /**
     * Update instructor
     */
    public function update($id = null)
    {
        $schoolId = session('school_id');
        $instructor = $this->instructorModel->find($id);
        
        if (!$instructor || $instructor->school_id != $schoolId) {
            return redirect()->to('/school/instructors')
                ->with('error', 'Instructor not found.');
        }

        if ($this->isVerified($instructor)) {
            return redirect()->to('/school/instructors')
                ->with('error', 'This instructor has been verified by DEO and cannot be modified.');
        }
        
        // Prevent updating if DEO approved report exists for this academic year
        $reportModel = new SchoolReportModel();
        $approvedReport = $reportModel->where('school_id', $schoolId)
                                     ->where('academic_year_id', $instructor->academic_year_id)
                                     ->where('status', 'approved')
                                     ->first();

        if ($approvedReport) {
            return redirect()->to('/school/instructors')
                ->with('error', 'Cannot update instructor after DEO has approved the report for this academic year.');
        }

        $rules = [
            'full_name' => 'required|min_length[3]|max_length[100]',
            'academic_year_id' => 'required|numeric',
            'position' => 'permit_empty',
            'contact' => 'permit_empty|max_length[100]',
            'qualification' => 'permit_empty',
            'teaching_level' => 'permit_empty',
            'citizen_id_number' => 'permit_empty|max_length[50]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $academicYearId = $this->request->getPost('academic_year_id');
        $citizenIdNumber = $this->request->getPost('citizen_id_number');
        $fullName = $this->request->getPost('full_name');
        
        // Check for duplicate
        if ($this->instructorModel->isDuplicate($schoolId, $academicYearId, $citizenIdNumber, $fullName, $id)) {
            return redirect()->back()
                ->with('error', 'Another instructor with this name or citizen ID already exists for this academic year.')
                ->withInput();
        }
        
        $data = [
            'academic_year_id' => $academicYearId,
            'full_name' => $fullName,
            'contact' => $this->request->getPost('contact') ?: null,
            'dob' => $this->request->getPost('dob') ?: null,
            'qualification' => $this->request->getPost('qualification') ?: null,
            'teaching_level' => $this->request->getPost('teaching_level') ?: null,
            'position' => $this->request->getPost('position') ?: null,
            'citizen_id_number' => $citizenIdNumber ?: null
        ];
        
        if ($this->instructorModel->update($id, $data)) {
            $this->auditService->logUpdate('instructor', $id, 'Updated instructor: ' . $fullName);
            
            return redirect()->to('/school/instructors')
                ->with('success', 'Instructor updated successfully.');
        } else {
            return redirect()->back()
                ->with('error', 'Failed to update instructor.')
                ->withInput();
        }
    }
    
    /**
     * Delete instructor
     */
    public function delete($id = null)
    {
        $schoolId = session('school_id');
        $instructor = $this->instructorModel->find($id);
        
        if (!$instructor || $instructor->school_id != $schoolId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Instructor not found.']);
        }

        if ($this->isVerified($instructor)) {
            return $this->response->setJSON(['success' => false, 'message' => 'This instructor has been verified by DEO and cannot be deleted.']);
        }
        
        // Prevent deleting if DEO approved report exists for this academic year
        $reportModel = new SchoolReportModel();
        $approvedReport = $reportModel->where('school_id', $schoolId)
                                     ->where('academic_year_id', $instructor->academic_year_id)
                                     ->where('status', 'approved')
                                     ->first();

        if ($approvedReport) {
            return $this->response->setJSON(['success' => false, 'message' => 'Cannot delete instructor after DEO has approved the report for this academic year.']);
        }

        $fullName = $instructor->full_name;
        
        if ($this->instructorModel->delete($id)) {
            $this->auditService->logDelete('instructor', $id, 'Deleted instructor: ' . $fullName);
            
            return $this->response->setJSON(['success' => true, 'message' => 'Instructor deleted successfully.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete instructor.']);
        }
    }
    
    /**
     * Import instructors page
     */
    public function import()
    {
        $settingModel = model('App\Models\SettingModel');
        $csvImportEnabled = $settingModel->getSetting('csv_import_enabled', true);
        
        if (!$csvImportEnabled) {
            return redirect()->to('/school/instructors')
                ->with('error', 'CSV import is currently disabled by administrator.');
        }
        
        $activeYear = $this->academicYearModel->getActiveYear();
        
        if (!$activeYear) {
            return redirect()->to('/school/instructors')
                ->with('error', 'Please activate an academic year first.');
        }
        
        $data = [
            'title' => 'Import Instructors',
            'page_title' => 'Bulk Import Instructors',
            'academic_year' => $activeYear
        ];
        
        return view('school/instructors/import', $data);
    }
    
    /**
     * Download CSV template
     */
    public function downloadTemplate()
    {
        $filename = 'instructor_import_template.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ];
        $data = [
            ['full_name', 'dob', 'qualification', 'teaching_level', 'position', 'citizen_id_number', 'contact'],
            ['John Doe', '1990-01-15', 'Bachelor Degree', 'Elementary', 'Instructor', 'CIT123456', '+231777000000'],
            ['Jane Smith', '1985-05-20', 'Master Degree', 'Junior High', 'Senior Instructor', 'CIT789012', 'jane@example.com']
        ];
        
        $output = fopen('php://temp', 'w');
        foreach ($data as $row) {
            fputcsv($output, $row);
        }
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);
        
        return $this->response->setHeader('Content-Type', 'text/csv')
                              ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
                              ->setBody($csv);
    }
    
    /**
     * Upload and process CSV
     */
    public function upload()
    {
        $settingModel = model('App\Models\SettingModel');
        $csvImportEnabled = $settingModel->getSetting('csv_import_enabled', true);
        
        if (!$csvImportEnabled) {
            return redirect()->back()->with('error', 'CSV import is currently disabled.');
        }
        
        $schoolId = session('school_id');
        $academicYearId = $this->request->getPost('academic_year_id');
        
        if (!$academicYearId) {
            return redirect()->back()->with('error', 'Please select an academic year.');
        }
        
        $file = $this->request->getFile('csv_file');
        
        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'Please select a valid CSV file.');
        }
        
        if ($file->getExtension() != 'csv') {
            return redirect()->back()->with('error', 'Please upload a CSV file.');
        }
        
        // Read CSV
        $handle = fopen($file->getPathname(), 'r');
        $rawHeaders = fgetcsv($handle);

        if (!$rawHeaders) {
            fclose($handle);
            return redirect()->back()->with('error', 'Empty CSV file. Please use the template.');
        }

        // Normalize headers: trim, lowercase, remove BOM
        $headers = array_map(function($h) {
            $h = trim($h);
            // remove UTF-8 BOM if present
            $h = preg_replace('/^\xEF\xBB\xBF/', '', $h);
            return strtolower($h);
        }, $rawHeaders);

        // Ensure at least the required 'full_name' column exists
        if (!in_array('full_name', $headers)) {
            fclose($handle);
            return redirect()->back()->with('error', 'CSV must include a "full_name" column. Please use the template.');
        }

        $expectedHeaders = ['full_name', 'dob', 'qualification', 'teaching_level', 'position', 'citizen_id_number', 'contact'];

        $successCount = 0;
        $errorCount = 0;
        $errors = [];
        $rowNumber = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;

            // Skip empty rows
            $allEmpty = true;
            foreach ($row as $cell) {
                if (trim($cell) !== '') { $allEmpty = false; break; }
            }
            if ($allEmpty) continue;

            // Map row values to headers safely (handle mismatched column counts)
            $mapped = [];
            for ($i = 0; $i < count($headers); $i++) {
                $mapped[$headers[$i]] = isset($row[$i]) ? trim($row[$i]) : null;
            }

            // Validate required fields
            $fullName = $mapped['full_name'] ?? null;
            if (empty($fullName)) {
                $errors[] = "Row {$rowNumber}: Full name is required";
                $errorCount++;
                continue;
            }

            // Check for duplicate
            $citizenId = !empty($mapped['citizen_id_number']) ? $mapped['citizen_id_number'] : null;

            if ($this->instructorModel->isDuplicate($schoolId, $academicYearId, $citizenId, $fullName)) {
                $errors[] = "Row {$rowNumber}: Duplicate entry for '{$fullName}'";
                $errorCount++;
                continue;
            }

            $insertData = [
                'school_id' => $schoolId,
                'academic_year_id' => $academicYearId,
                'full_name' => $fullName,
                'dob' => !empty($mapped['dob']) ? $mapped['dob'] : null,
                'qualification' => !empty($mapped['qualification']) ? $mapped['qualification'] : null,
                'teaching_level' => !empty($mapped['teaching_level']) ? $mapped['teaching_level'] : null,
                'position' => !empty($mapped['position']) ? $mapped['position'] : null,
                'citizen_id_number' => !empty($mapped['citizen_id_number']) ? $mapped['citizen_id_number'] : null,
                'contact' => !empty($mapped['contact']) ? $mapped['contact'] : null
            ];

            // Attempt insert; skip model validation for bulk import to allow flexible values
            try {
                $insertResult = $this->instructorModel->skipValidation(true)->insert($insertData);
            } catch (\Exception $e) {
                $insertResult = false;
                $dbError = $e->getMessage();
            }

            if ($insertResult) {
                $successCount++;
            } else {
                // Try to get model validation errors
                $modelErrors = $this->instructorModel->errors() ?? [];
                if (!empty($modelErrors)) {
                    $errors[] = "Row {$rowNumber}: " . implode('; ', $modelErrors);
                } else {
                    // Try DB error
                    $db = $this->instructorModel->db ?? null;
                    $dberr = null;
                    if ($db) {
                        $dberr = $db->error();
                    }
                    if (!empty($dbError)) {
                        $errors[] = "Row {$rowNumber}: Insert error - " . $dbError;
                    } elseif (!empty($dberr) && isset($dberr['message'])) {
                        $errors[] = "Row {$rowNumber}: Insert error - " . $dberr['message'];
                    } else {
                        $errors[] = "Row {$rowNumber}: Database error";
                    }
                }
                $errorCount++;
            }
        }
        
        fclose($handle);
        
        $this->auditService->logImport('instructor', "Imported {$successCount} instructors, {$errorCount} errors");
        
        $message = "Import completed. {$successCount} instructors added successfully.";
        if ($errorCount > 0) {
            $message .= " {$errorCount} errors occurred.";
            session()->setFlashdata('import_errors', $errors);
        }
        
        return redirect()->to('/school/instructors')
            ->with('success', $message);
    }

    private function isVerified($record)
    {
        return isset($record->verification_status) && $record->verification_status === 'verified';
    }
}
