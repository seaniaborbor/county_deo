<?php

namespace App\Controllers\School;

use App\Controllers\BaseController;
use App\Models\StudentModel;
use App\Models\AcademicYearModel;
use App\Services\AuditService;
use App\Services\ImageService;

class StudentController extends BaseController
{
    protected $studentModel;
    protected $academicYearModel;
    protected $auditService;
    protected $imageService;
    
    public function __construct()
    {
        $this->studentModel = new StudentModel();
        $this->academicYearModel = new AcademicYearModel();
        $this->auditService = new AuditService();
        $this->imageService = new ImageService();
    }
    
    /**
     * Display list of students
     */
    public function index()
    {
        $schoolId = session('school_id');
        $academicYearId = $this->request->getGet('academic_year');
        $remark = $this->request->getGet('remark');
        $search = $this->request->getGet('search');
        
        if (!$academicYearId) {
            $activeYear = $this->academicYearModel->getActiveYear();
            $academicYearId = $activeYear ? $activeYear->id : null;
        }
        
        if ($search) {
            $students = $this->studentModel->searchStudents($schoolId, $search, $academicYearId);
        } else {
            $students = $this->studentModel->getBySchool($schoolId, $academicYearId, $remark);
        }
        
        $stats = $this->studentModel->getStatsBySchool($schoolId, $academicYearId);
        
        $data = [
            'title' => 'Students',
            'page_title' => 'Manage Students (Non-Promoted)',
            'students' => $students,
            'stats' => $stats,
            'academic_years' => $this->academicYearModel->findAll(),
            'current_academic_year' => $academicYearId,
            'current_remark' => $remark,
            'search' => $search,
            'remarks' => ['Failed', 'Expelled', 'Dropped', 'Not Promoted']
        ];
        
        return view('school/students/index', $data);
    }
    
    /**
     * Show create form
     */
    public function create()
    {
        $schoolId = session('school_id');
        $activeYear = $this->academicYearModel->getActiveYear();
        
        if (!$activeYear) {
            return redirect()->to('/school/students')
                ->with('error', 'Please activate an academic year first.');
        }
        
        $data = [
            'title' => 'Add Student',
            'page_title' => 'Add New Student',
            'academic_years' => $this->academicYearModel->findAll(),
            'remarks' => ['Failed', 'Expelled', 'Dropped', 'Not Promoted']
        ];
        
        return view('school/students/create', $data);
    }
    
    /**
     * Store new student
     */
    public function store()
    {
        $schoolId = session('school_id');
        
        $rules = [
            'student_name' => 'required|min_length[3]|max_length[100]',
            'academic_year_id' => 'required|numeric',
            'class' => 'permit_empty|max_length[50]',
            'remark' => 'permit_empty'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $academicYearId = $this->request->getPost('academic_year_id');
        $studentName = $this->request->getPost('student_name');
        $class = $this->request->getPost('class');
        
        // Check for duplicate
        if ($this->studentModel->isDuplicate($schoolId, $academicYearId, $studentName, $class)) {
            return redirect()->back()
                ->with('error', 'A student with this name already exists for this academic year.')
                ->withInput();
        }
        
        $data = [
            'school_id' => $schoolId,
            'academic_year_id' => $academicYearId,
            'student_name' => $studentName,
            'class' => $class ?: null,
            'remark' => $this->request->getPost('remark') ?: null
        ];
        
        if ($this->studentModel->insert($data)) {
            $id = $this->studentModel->getInsertID();
            
            $this->auditService->logCreate('student', $id, 'Added student: ' . $studentName);
            
            return redirect()->to('/school/students')
                ->with('success', 'Student added successfully.');
        } else {
            return redirect()->back()
                ->with('error', 'Failed to add student.')
                ->withInput();
        }
    }
    
    /**
     * Show edit form
     */
    public function edit($id = null)
    {
        $schoolId = session('school_id');
        $student = $this->studentModel->find($id);
        
        if (!$student || $student->school_id != $schoolId) {
            return redirect()->to('/school/students')
                ->with('error', 'Student not found.');
        }

        if ($this->isVerified($student)) {
            return redirect()->to('/school/students')
                ->with('error', 'This student has been verified by DEO and cannot be modified.');
        }
        
        $data = [
            'title' => 'Edit Student',
            'page_title' => 'Edit Student Information',
            'student' => $student,
            'academic_years' => $this->academicYearModel->findAll(),
            'remarks' => ['Failed', 'Expelled', 'Dropped', 'Not Promoted']
        ];
        
        return view('school/students/edit', $data);
    }
    
    /**
     * Update student
     */
    public function update($id = null)
    {
        $schoolId = session('school_id');
        $student = $this->studentModel->find($id);
        
        if (!$student || $student->school_id != $schoolId) {
            return redirect()->to('/school/students')
                ->with('error', 'Student not found.');
        }

        if ($this->isVerified($student)) {
            return redirect()->to('/school/students')
                ->with('error', 'This student has been verified by DEO and cannot be modified.');
        }
        
        // Prevent updating if DEO approved report exists for this academic year
        $reportModel = model('App\Models\SchoolReportModel');
        $approvedReport = $reportModel->where('school_id', $schoolId)
                                     ->where('academic_year_id', $student->academic_year_id)
                                     ->where('status', 'approved')
                                     ->first();

        if ($approvedReport) {
            return redirect()->to('/school/students')
                ->with('error', 'Cannot update student after DEO has approved the report for this academic year.');
        }

        $rules = [
            'student_name' => 'required|min_length[3]|max_length[100]',
            'academic_year_id' => 'required|numeric',
            'class' => 'permit_empty|max_length[50]',
            'remark' => 'permit_empty'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $academicYearId = $this->request->getPost('academic_year_id');
        $studentName = $this->request->getPost('student_name');
        $class = $this->request->getPost('class');
        
        // Check for duplicate
        if ($this->studentModel->isDuplicate($schoolId, $academicYearId, $studentName, $class, $id)) {
            return redirect()->back()
                ->with('error', 'Another student with this name already exists for this academic year.')
                ->withInput();
        }
        
        $data = [
            'academic_year_id' => $academicYearId,
            'student_name' => $studentName,
            'class' => $class ?: null,
            'remark' => $this->request->getPost('remark') ?: null
        ];
        
        if ($this->studentModel->update($id, $data)) {
            $this->auditService->logUpdate('student', $id, 'Updated student: ' . $studentName);
            
            return redirect()->to('/school/students')
                ->with('success', 'Student updated successfully.');
        } else {
            return redirect()->back()
                ->with('error', 'Failed to update student.')
                ->withInput();
        }
    }
    
    /**
     * Delete student
     */
    public function delete($id = null)
    {
        $schoolId = session('school_id');
        $student = $this->studentModel->find($id);
        
        if (!$student || $student->school_id != $schoolId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Student not found.']);
        }

        if ($this->isVerified($student)) {
            return $this->response->setJSON(['success' => false, 'message' => 'This student has been verified by DEO and cannot be deleted.']);
        }
        
        // Prevent deleting if DEO approved report exists for this academic year
        $reportModel = model('App\Models\SchoolReportModel');
        $approvedReport = $reportModel->where('school_id', $schoolId)
                                     ->where('academic_year_id', $student->academic_year_id)
                                     ->where('status', 'approved')
                                     ->first();

        if ($approvedReport) {
            return $this->response->setJSON(['success' => false, 'message' => 'Cannot delete student after DEO has approved the report for this academic year.']);
        }

        $studentName = $student->student_name;
        
        // Delete photo if exists
        if ($student->photo && file_exists(FCPATH . 'assets/uploads/students/' . $student->photo)) {
            unlink(FCPATH . 'assets/uploads/students/' . $student->photo);
        }
        if ($student->thumbnail && file_exists(FCPATH . 'assets/uploads/thumbnails/' . $student->thumbnail)) {
            unlink(FCPATH . 'assets/uploads/thumbnails/' . $student->thumbnail);
        }
        
        if ($this->studentModel->delete($id)) {
            $this->auditService->logDelete('student', $id, 'Deleted student: ' . $studentName);
            
            return $this->response->setJSON(['success' => true, 'message' => 'Student deleted successfully.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete student.']);
        }
    }
    
    /**
     * Upload student photo
     */
    public function uploadPhoto($id = null)
    {
        $schoolId = session('school_id');
        $student = $this->studentModel->find($id);
        
        if (!$student || $student->school_id != $schoolId) {
            return redirect()->back()->with('error', 'Student not found.');
        }

        if ($this->isVerified($student)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'This student has been verified by DEO and cannot be modified.']);
            }

            return redirect()->back()->with('error', 'This student has been verified by DEO and cannot be modified.');
        }
        
        $file = $this->request->getFile('photo');
        
        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'Please select a valid image file.');
        }
        
        // Get settings
        $settingModel = model('App\Models\SettingModel');
        $maxSize = $settingModel->getSetting('max_photo_size', 5242880);
        $allowedTypes = explode(',', $settingModel->getSetting('allowed_image_types', 'jpg,jpeg,png'));
        
        // Validate file
        if ($file->getSize() > $maxSize) {
            return redirect()->back()->with('error', 'File size exceeds limit. Maximum ' . ($maxSize / 1024 / 1024) . 'MB');
        }
        
        $extension = strtolower($file->getExtension());
        if (!in_array($extension, $allowedTypes)) {
            return redirect()->back()->with('error', 'Invalid file type. Allowed: ' . implode(', ', $allowedTypes));
        }
        
        // Generate unique filename
        $newName = 'student_' . $id . '_' . time() . '.' . $extension;
        $uploadPath = FCPATH . 'assets/uploads/students/';
        $thumbnailPath = FCPATH . 'assets/uploads/thumbnails/';
        
        // Create directories if not exists
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }
        if (!is_dir($thumbnailPath)) {
            mkdir($thumbnailPath, 0777, true);
        }
        
        // Move file
        $file->move($uploadPath, $newName);
        
        // Create thumbnail
        $thumbnailName = 'thumb_' . $newName;
        $this->createThumbnail($uploadPath . $newName, $thumbnailPath . $thumbnailName);
        
        // Delete old files
        if ($student->photo && file_exists($uploadPath . $student->photo)) {
            unlink($uploadPath . $student->photo);
        }
        if ($student->thumbnail && file_exists($thumbnailPath . $student->thumbnail)) {
            unlink($thumbnailPath . $student->thumbnail);
        }
        
        // Update student
        $this->studentModel->update($id, [
            'photo' => $newName,
            'thumbnail' => $thumbnailName
        ]);
        
        $this->auditService->logUpload('student', $id, 'Uploaded photo for student: ' . $student->student_name);
        
        return redirect()->back()->with('success', 'Student photo uploaded successfully.');
    }
    
    /**
     * Delete student photo
     */
    public function deletePhoto($id = null)
    {
        $schoolId = session('school_id');
        $student = $this->studentModel->find($id);
        
        if (!$student || $student->school_id != $schoolId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Student not found.']);
        }

        if ($this->isVerified($student)) {
            return $this->response->setJSON(['success' => false, 'message' => 'This student has been verified by DEO and cannot be modified.']);
        }
        
        $uploadPath = FCPATH . 'assets/uploads/students/';
        $thumbnailPath = FCPATH . 'assets/uploads/thumbnails/';
        
        if ($student->photo && file_exists($uploadPath . $student->photo)) {
            unlink($uploadPath . $student->photo);
        }
        if ($student->thumbnail && file_exists($thumbnailPath . $student->thumbnail)) {
            unlink($thumbnailPath . $student->thumbnail);
        }
        
        $this->studentModel->update($id, [
            'photo' => null,
            'thumbnail' => null
        ]);
        
        $this->auditService->logUpdate('student', $id, 'Deleted photo for student: ' . $student->student_name);
        
        return $this->response->setJSON(['success' => true, 'message' => 'Photo deleted successfully.']);
    }
    
    /**
     * Create thumbnail
     */
    private function createThumbnail($sourcePath, $destinationPath)
    {
        $settingModel = model('App\Models\SettingModel');
        $thumbWidth = $settingModel->getSetting('thumbnail_width', 150);
        $thumbHeight = $settingModel->getSetting('thumbnail_height', 150);
        
        list($width, $height, $type) = getimagesize($sourcePath);
        
        // Calculate crop dimensions
        $cropSize = min($width, $height);
        $cropX = ($width - $cropSize) / 2;
        $cropY = ($height - $cropSize) / 2;
        
        // Create image based on type
        switch ($type) {
            case IMAGETYPE_JPEG:
                $source = imagecreatefromjpeg($sourcePath);
                break;
            case IMAGETYPE_PNG:
                $source = imagecreatefrompng($sourcePath);
                break;
            default:
                return false;
        }
        
        // Create thumbnail
        $thumbnail = imagecreatetruecolor($thumbWidth, $thumbHeight);
        
        // Preserve transparency for PNG
        if ($type == IMAGETYPE_PNG) {
            imagealphablending($thumbnail, false);
            imagesavealpha($thumbnail, true);
            $transparent = imagecolorallocatealpha($thumbnail, 255, 255, 255, 127);
            imagefilledrectangle($thumbnail, 0, 0, $thumbWidth, $thumbHeight, $transparent);
        }
        
        // Copy and resize cropped image
        imagecopyresampled($thumbnail, $source, 0, 0, $cropX, $cropY, $thumbWidth, $thumbHeight, $cropSize, $cropSize);
        
        // Save thumbnail
        if ($type == IMAGETYPE_JPEG) {
            imagejpeg($thumbnail, $destinationPath, 90);
        } else {
            imagepng($thumbnail, $destinationPath, 9);
        }
        
        imagedestroy($source);
        imagedestroy($thumbnail);
        
        return true;
    }
    
    /**
     * Import students page
     */
    public function import()
    {
        $settingModel = model('App\Models\SettingModel');
        $csvImportEnabled = $settingModel->getSetting('csv_import_enabled', true);
        
        if (!$csvImportEnabled) {
            return redirect()->to('/school/students')
                ->with('error', 'CSV import is currently disabled by administrator.');
        }
        
        $activeYear = $this->academicYearModel->getActiveYear();
        
        if (!$activeYear) {
            return redirect()->to('/school/students')
                ->with('error', 'Please activate an academic year first.');
        }
        
        $data = [
            'title' => 'Import Students',
            'page_title' => 'Bulk Import Students',
            'academic_year' => $activeYear,
            'remarks' => ['Failed', 'Expelled', 'Dropped', 'Not Promoted']
        ];
        
        return view('school/students/import', $data);
    }
    
    /**
     * Download CSV template
     */
    public function downloadTemplate()
    {
        $filename = 'student_import_template.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ];
        
        $data = [
            ['student_name', 'class', 'remark'],
            ['John Doe', 'Grade 10', 'Failed'],
            ['Jane Smith', 'Grade 11', 'Not Promoted'],
            ['Mark Johnson', 'Grade 12', 'Expelled']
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
        $headers = fgetcsv($handle);
        
        $expectedHeaders = ['student_name', 'class', 'remark'];
        
        if (!$headers || count(array_intersect($expectedHeaders, $headers)) < 2) {
            fclose($handle);
            return redirect()->back()->with('error', 'Invalid CSV format. Please use the template.');
        }
        
        $successCount = 0;
        $errorCount = 0;
        $errors = [];
        $rowNumber = 1;
        
        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;
            
            $data = array_combine($headers, $row);
            
            // Validate required fields
            if (empty($data['student_name'])) {
                $errors[] = "Row {$rowNumber}: Student name is required";
                $errorCount++;
                continue;
            }
            
            // Validate remark if provided
            $remark = !empty($data['remark']) ? $data['remark'] : null;
            $validRemarks = ['Failed', 'Expelled', 'Dropped', 'Not Promoted'];
            if ($remark && !in_array($remark, $validRemarks)) {
                $errors[] = "Row {$rowNumber}: Invalid remark. Allowed: " . implode(', ', $validRemarks);
                $errorCount++;
                continue;
            }
            
            // Check for duplicate
            $class = !empty($data['class']) ? $data['class'] : null;
            
            if ($this->studentModel->isDuplicate($schoolId, $academicYearId, $data['student_name'], $class)) {
                $errors[] = "Row {$rowNumber}: Duplicate entry for '{$data['student_name']}'";
                $errorCount++;
                continue;
            }
            
            $insertData = [
                'school_id' => $schoolId,
                'academic_year_id' => $academicYearId,
                'student_name' => $data['student_name'],
                'class' => $class,
                'remark' => $remark
            ];
            
            if ($this->studentModel->insert($insertData)) {
                $successCount++;
            } else {
                $errors[] = "Row {$rowNumber}: Database error";
                $errorCount++;
            }
        }
        
        fclose($handle);
        
        $this->auditService->logImport('student', "Imported {$successCount} students, {$errorCount} errors");
        
        $message = "Import completed. {$successCount} students added successfully.";
        if ($errorCount > 0) {
            $message .= " {$errorCount} errors occurred.";
            session()->setFlashdata('import_errors', $errors);
        }
        
        return redirect()->to('/school/students')
            ->with('success', $message);
    }

    private function isVerified($record)
    {
        return isset($record->verification_status) && $record->verification_status === 'verified';
    }
}
