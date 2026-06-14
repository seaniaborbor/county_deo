<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SchoolModel;
use App\Models\UserModel;
use App\Models\RoleModel;
use App\Services\AuditService;
use App\Services\EmailService;

class SchoolController extends BaseController
{
    protected $schoolModel;
    protected $userModel;
    protected $roleModel;
    protected $auditService;
    protected $emailService;
    
    public function __construct()
    {
        $this->schoolModel = new SchoolModel();
        $this->userModel = new UserModel();
        $this->roleModel = new RoleModel();
        $this->auditService = new AuditService();
        $this->emailService = new EmailService();
    }
    
    /**
     * Display list of schools
     */
    public function index()
    {
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');
        
        if ($search) {
            $schools = $this->schoolModel->searchSchools($search);
        } else {
            $schools = $this->schoolModel->getSchoolsByStatus($status);
        }
        
        $data = [
            'title' => 'Schools',
            'page_title' => 'School Management',
            'schools' => $schools,
            'counts' => $this->schoolModel->getCountByStatus(),
            'current_status' => $status,
            'search' => $search,
            'pending_count' => $this->schoolModel->getPendingCount()
        ];
        
        return view('admin/schools/index', $data);
    }
    
    /**
     * Show create form
     */
    public function create()
    {
        $data = [
            'title' => 'Register School',
            'page_title' => 'Register New School',
            'school_types' => ['Primary', 'Secondary', 'Combined', 'Vocational', 'College'],
            'school_categories' => $this->getSchoolCategories(),
            'counties' => $this->getLiberiaCounties()
        ];
        
        return view('admin/schools/create', $data);
    }
    
    /**
     * Store new school
     */
    public function store()
    {
        $rules = [
            'school_name' => 'required|min_length[3]|max_length[200]',
            'school_type' => 'required',
            'category' => 'required|in_list[Public,Private,Faith Based,Others]',
            'phone' => 'permit_empty|max_length[20]',
            'email' => 'permit_empty|valid_email',
            'county' => 'permit_empty|max_length[100]',
            'district' => 'permit_empty|max_length[100]',
            'principal_name' => 'permit_empty|max_length[100]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $data = [
            'school_name' => $this->request->getPost('school_name'),
            'school_type' => $this->request->getPost('school_type'),
            'category' => $this->request->getPost('category'),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
            'address' => $this->request->getPost('address'),
            'county' => $this->request->getPost('county'),
            'district' => $this->request->getPost('district'),
            'principal_name' => $this->request->getPost('principal_name'),
            'status' => 'pending',
            'created_by' => session('user_id')
        ];
        
        if ($this->schoolModel->insert($data)) {
            $id = $this->schoolModel->getInsertID();
            
            // Log audit
            $this->auditService->logCreate('school', $id, 'Registered new school: ' . $data['school_name']);
            
            return redirect()->to('/admin/schools')
                ->with('success', 'School registered successfully. Awaiting approval.');
        } else {
            return redirect()->back()
                ->with('error', 'Failed to register school.')
                ->withInput();
        }
    }
    
  public function view($id = null)
{
    $school = $this->schoolModel->find($id);
    
    if (!$school) {
        return redirect()->to('/admin/schools')
            ->with('error', 'School not found.');
    }
    
    // Get stats
    $instructorModel = model('App\Models\InstructorModel');
    $studentModel = model('App\Models\StudentModel');
    $academicYearModel = model('App\Models\AcademicYearModel');
    
    // Get approver info
    $approver = null;
    if ($school->approved_by) {
        $approver = $this->userModel->find($school->approved_by);
    }
    
    $data = [
        'title' => $school->school_name,
        'page_title' => 'School Details',
        'school' => $school,
        'approver' => $approver,
        'instructor_count' => $instructorModel->where('school_id', $id)->countAllResults(),
        'student_count' => $studentModel->where('school_id', $id)->countAllResults(),
        'active_year' => $academicYearModel->getActiveYear()  // Add this line
    ];
    
    return view('admin/schools/view', $data);
}
    
    /**
     * Show edit form
     */
    public function edit($id = null)
    {
        $school = $this->schoolModel->find($id);
        
        if (!$school) {
            return redirect()->to('/admin/schools')
                ->with('error', 'School not found.');
        }
        
        $data = [
            'title' => 'Edit School',
            'page_title' => 'Edit School Information',
            'school' => $school,
            'school_types' => ['Primary', 'Secondary', 'Combined', 'Vocational', 'College'],
            'school_categories' => $this->getSchoolCategories(),
            'counties' => $this->getLiberiaCounties()
        ];
        
        return view('admin/schools/edit', $data);
    }
    
    /**
     * Update school
     */
    public function update($id = null)
    {
        $school = $this->schoolModel->find($id);
        
        if (!$school) {
            return redirect()->to('/admin/schools')
                ->with('error', 'School not found.');
        }
        
        $rules = [
            'school_name' => 'required|min_length[3]|max_length[200]',
            'school_type' => 'required',
            'category' => 'required|in_list[Public,Private,Faith Based,Others]',
            'phone' => 'permit_empty|max_length[20]',
            'email' => 'permit_empty|valid_email',
            'county' => 'permit_empty|max_length[100]',
            'district' => 'permit_empty|max_length[100]',
            'principal_name' => 'permit_empty|max_length[100]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $data = [
            'school_name' => $this->request->getPost('school_name'),
            'school_type' => $this->request->getPost('school_type'),
            'category' => $this->request->getPost('category'),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
            'address' => $this->request->getPost('address'),
            'county' => $this->request->getPost('county'),
            'district' => $this->request->getPost('district'),
            'principal_name' => $this->request->getPost('principal_name')
        ];
        
        if ($this->schoolModel->update($id, $data)) {
            // Log audit
            $this->auditService->logUpdate('school', $id, 'Updated school: ' . $data['school_name']);
            
            return redirect()->to('/admin/schools')
                ->with('success', 'School updated successfully.');
        } else {
            return redirect()->back()
                ->with('error', 'Failed to update school.')
                ->withInput();
        }
    }
    
    /**
     * Approve school with account creation
     */
    public function approve($id = null)
    {
        $school = $this->schoolModel->find($id);
        
        if (!$school) {
            return redirect()->to('/admin/schools')
                ->with('error', 'School not found.');
        }
        
        // Check if school has email
        if (empty($school->email)) {
            return redirect()->to('/admin/schools')
                ->with('error', 'Cannot approve school without an email address. Please edit the school and add an email first.');
        }
        
        // Approve the school
        if ($this->schoolModel->approveSchool($id, session('user_id'))) {
            
            // Create school admin user account
            $credentials = $this->createSchoolAdminAccount($school);
            
            if ($credentials) {
                // Send email with credentials using EmailService
                $emailSent = $this->emailService->sendSchoolApproval($school, $credentials);
                
                if ($emailSent) {
                    $message = 'School approved successfully! Admin account created and credentials sent to ' . $school->email;
                } else {
                    $message = 'School approved successfully! Admin account created but email could not be sent. Please check SMTP settings.';
                    session()->setFlashdata('warning', 'Email could not be sent. Please check your SMTP configuration.');
                }
                
                // Log audit
                $this->auditService->logUpdate('school', $id, 'Approved school: ' . $school->school_name);
                
                // Store credentials in flash for display (in case email fails)
                session()->setFlashdata('new_credentials', $credentials);
                
                return redirect()->to('/admin/schools')
                    ->with('success', $message);
            } else {
                return redirect()->to('/admin/schools')
                    ->with('warning', 'School approved but admin account already exists. No new credentials sent.');
            }
        } else {
            return redirect()->to('/admin/schools')
                ->with('error', 'Failed to approve school.');
        }
    }
    
    /**
     * Show reject form
     */
    public function rejectForm($id = null)
    {
        $school = $this->schoolModel->find($id);
        
        if (!$school) {
            return redirect()->to('/admin/schools')
                ->with('error', 'School not found.');
        }
        
        $data = [
            'title' => 'Reject School',
            'page_title' => 'Reject School Application',
            'school' => $school
        ];
        
        return view('admin/schools/reject', $data);
    }
    
    /**
     * Reject school application
     */
    public function reject($id = null)
    {
        $school = $this->schoolModel->find($id);
        
        if (!$school) {
            return redirect()->to('/admin/schools')
                ->with('error', 'School not found.');
        }
        
        $reason = $this->request->getPost('reason');
        
        if (empty($reason)) {
            return redirect()->back()
                ->with('error', 'Please provide a reason for rejection.');
        }
        
        if ($this->schoolModel->rejectSchool($id, session('user_id'), $reason)) {
            
            // Send rejection email using EmailService
            $this->emailService->sendSchoolRejection($school, $reason);
            
            // Log audit
            $this->auditService->logUpdate('school', $id, 'Rejected school: ' . $school->school_name . ' - Reason: ' . $reason);
            
            return redirect()->to('/admin/schools?status=rejected')
                ->with('info', 'School application rejected. Notification sent to the school.');
        } else {
            return redirect()->to('/admin/schools')
                ->with('error', 'Failed to reject school.');
        }
    }
    
    /**
     * Show suspend form
     */
    public function suspendForm($id = null)
    {
        $school = $this->schoolModel->find($id);
        
        if (!$school) {
            return redirect()->to('/admin/schools')
                ->with('error', 'School not found.');
        }
        
        $data = [
            'title' => 'Suspend School',
            'page_title' => 'Suspend School',
            'school' => $school
        ];
        
        return view('admin/schools/suspend', $data);
    }
    
    /**
     * Suspend school
     */
    public function suspend($id = null)
    {
        $school = $this->schoolModel->find($id);
        
        if (!$school) {
            return redirect()->to('/admin/schools')
                ->with('error', 'School not found.');
        }
        
        $reason = $this->request->getPost('reason');
        
        if ($this->schoolModel->suspendSchool($id, $reason)) {
            
            // Send suspension email using EmailService
            $this->emailService->sendSchoolSuspension($school, $reason);
            
            // Log audit
            $this->auditService->logUpdate('school', $id, 'Suspended school: ' . $school->school_name);
            
            return redirect()->to('/admin/schools?status=suspended')
                ->with('warning', 'School suspended successfully.');
        } else {
            return redirect()->to('/admin/schools')
                ->with('error', 'Failed to suspend school.');
        }
    }
    
    /**
     * Reinstate school
     */
    public function reinstate($id = null)
    {
        $school = $this->schoolModel->find($id);
        
        if (!$school) {
            return redirect()->to('/admin/schools')
                ->with('error', 'School not found.');
        }
        
        if ($this->schoolModel->reinstateSchool($id)) {
            
            // Send reinstatement email using EmailService
            $this->emailService->sendSchoolReinstatement($school);
            
            // Log audit
            $this->auditService->logUpdate('school', $id, 'Reinstated school: ' . $school->school_name);
            
            return redirect()->to('/admin/schools?status=approved')
                ->with('success', 'School reinstated successfully.');
        } else {
            return redirect()->to('/admin/schools')
                ->with('error', 'Failed to reinstate school.');
        }
    }
    
    /**
     * Resend credentials to school admin
     */
    public function resendCredentials($id = null)
    {
        $school = $this->schoolModel->find($id);
        
        if (!$school || $school->status != 'approved') {
            return redirect()->to('/admin/schools')
                ->with('error', 'School not found or not approved.');
        }
        
        // Find existing admin user
        $adminUser = $this->userModel->where('email', $school->email)->first();
        
        if (!$adminUser) {
            return redirect()->to('/admin/schools')
                ->with('error', 'No admin account found for this school.');
        }
        
        // Generate new password
        $newPassword = $this->generateRandomPassword();
        $this->userModel->update($adminUser->id, [
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);
        
        // Send email with new credentials using EmailService
        $this->emailService->sendCredentials($school, $adminUser->username, $newPassword);
        
        // Log audit
        $this->auditService->logUpdate('school', $id, 'Resent credentials for school: ' . $school->school_name);
        
        return redirect()->to('/admin/schools')
            ->with('success', 'New credentials sent to ' . $school->email);
    }
    
    /**
     * Delete school
     */
    public function delete($id = null)
    {
        $school = $this->schoolModel->find($id);
        
        if (!$school) {
            return $this->response->setJSON(['success' => false, 'message' => 'School not found.']);
        }
        
        $schoolName = $school->school_name;
        
        if ($this->schoolModel->delete($id)) {
            // Log audit
            $this->auditService->logDelete('school', $id, 'Deleted school: ' . $schoolName);
            
            return $this->response->setJSON(['success' => true, 'message' => 'School deleted successfully.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete school.']);
        }
    }
    
    /**
     * Upload school logo
     */
    public function uploadLogo($id = null)
    {
        $school = $this->schoolModel->find($id);
        
        if (!$school) {
            return redirect()->back()->with('error', 'School not found.');
        }
        
        $file = $this->request->getFile('logo');
        
        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'Please select a valid image file.');
        }
        
        // Get settings
        $settingModel = model('App\Models\SettingModel');
        $maxSize = $settingModel->getSetting('max_logo_size', 2097152);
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
        $newName = 'school_' . $id . '_' . time() . '.' . $extension;
        $uploadPath = FCPATH . 'assets/uploads/schools/';
        
        // Create directory if not exists
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }
        
        // Move file
        $file->move($uploadPath, $newName);
        
        // Delete old logo
        if ($school->logo && file_exists($uploadPath . $school->logo)) {
            unlink($uploadPath . $school->logo);
        }
        
        // Update school
        $this->schoolModel->update($id, ['logo' => $newName]);
        
        // Log audit
        $this->auditService->logUpload('school', $id, 'Uploaded logo for school: ' . $school->school_name);
        
        return redirect()->back()->with('success', 'School logo uploaded successfully.');
    }
    
    /**
     * Create school admin account
     */
    private function createSchoolAdminAccount($school)
    {
        // Check if admin already exists
        $existingUser = $this->userModel->where('email', $school->email)->first();
        
        if ($existingUser) {
            // Check if user already has school admin role
            $userRoles = $this->userModel->getUserRoles($existingUser->id);
            $hasSchoolAdminRole = false;
            
            foreach ($userRoles as $role) {
                if ($role->role_name === 'school_admin') {
                    $hasSchoolAdminRole = true;
                    break;
                }
            }
            
            if (!$hasSchoolAdminRole) {
                $schoolAdminRole = $this->roleModel->where('role_name', 'school_admin')->first();
                if ($schoolAdminRole) {
                    $this->userModel->assignRole($existingUser->id, $schoolAdminRole->id, $school->id);
                }
            }
            
            return null;
        }
        
        // Generate username from school name
        $username = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $school->school_name));
        $username = substr($username, 0, 50);
        
        // Check if username exists
        $checkUsername = $this->userModel->where('username', $username)->first();
        if ($checkUsername) {
            $username = $username . '_' . $school->id;
        }
        
        // Generate random password
        $password = $this->generateRandomPassword();
        
        // Create user
        $userId = $this->userModel->insert([
            'email' => $school->email,
            'username' => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'is_active' => 1
        ]);
        
        // Assign school admin role
        $schoolAdminRole = $this->roleModel->where('role_name', 'school_admin')->first();
        
        if ($schoolAdminRole) {
            $this->userModel->assignRole($userId, $schoolAdminRole->id, $school->id);
        }
        
        return [
            'username' => $username,
            'password' => $password
        ];
    }
    
    /**
     * Generate random password
     */
    private function generateRandomPassword($length = 10)
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%';
        return substr(str_shuffle($chars), 0, $length);
    }
    
    /**
     * Get Liberia counties
     */
    private function getLiberiaCounties()
    {
        return [
            'Bomi', 'Bong', 'Gbarpolu', 'Grand Bassa', 'Grand Cape Mount',
            'Grand Gedeh', 'Grand Kru', 'Lofa', 'Margibi', 'Maryland',
            'Montserrado', 'Nimba', 'River Cess', 'River Gee', 'Sinoe'
        ];
    }

    private function getSchoolCategories()
    {
        return ['Public', 'Private', 'Faith Based', 'Others'];
    }
}
