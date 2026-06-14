<?php

namespace App\Controllers\School;

use App\Controllers\BaseController;
use App\Models\SchoolModel;
use App\Models\AcademicYearModel;
use App\Models\InstructorModel;
use App\Models\StudentModel;
use App\Models\MessageModel;
use App\Services\AuditService;

class DashboardController extends BaseController
{
    protected $schoolModel;
    protected $academicYearModel;
    protected $instructorModel;
    protected $studentModel;
    protected $messageModel;
    protected $auditService;
    
    public function __construct()
    {
        $this->schoolModel = new SchoolModel();
        $this->academicYearModel = new AcademicYearModel();
        $this->instructorModel = new InstructorModel();
        $this->studentModel = new StudentModel();
        $this->messageModel = new MessageModel();
        $this->auditService = new AuditService();
    }
    
    /**
     * School Dashboard Home
     */
    public function index()
    {
        $schoolId = session('school_id');
        
        if (!$schoolId) {
            return redirect()->to('/login')
                ->with('error', 'School account not properly configured.');
        }
        
        $school = $this->schoolModel->find($schoolId);
        $activeYear = $this->academicYearModel->getActiveYear();
        
        // Get statistics
        $stats = [
            'total_instructors' => $this->instructorModel->where('school_id', $schoolId)->countAllResults(),
            'total_students' => $this->studentModel->where('school_id', $schoolId)->countAllResults(),
            'current_year_instructors' => $activeYear ? 
                $this->instructorModel->where('school_id', $schoolId)
                    ->where('academic_year_id', $activeYear->id)
                    ->countAllResults() : 0,
            'current_year_students' => $activeYear ?
                $this->studentModel->where('school_id', $schoolId)
                    ->where('academic_year_id', $activeYear->id)
                    ->countAllResults() : 0,
            'failed_students' => $activeYear ?
                $this->studentModel->where('school_id', $schoolId)
                    ->where('academic_year_id', $activeYear->id)
                    ->where('remark', 'Failed')
                    ->countAllResults() : 0,
            'expelled_students' => $activeYear ?
                $this->studentModel->where('school_id', $schoolId)
                    ->where('academic_year_id', $activeYear->id)
                    ->where('remark', 'Expelled')
                    ->countAllResults() : 0,
            'dropped_students' => $activeYear ?
                $this->studentModel->where('school_id', $schoolId)
                    ->where('academic_year_id', $activeYear->id)
                    ->where('remark', 'Dropped')
                    ->countAllResults() : 0,
            'not_promoted_students' => $activeYear ?
                $this->studentModel->where('school_id', $schoolId)
                    ->where('academic_year_id', $activeYear->id)
                    ->where('remark', 'Not Promoted')
                    ->countAllResults() : 0
        ];
        
        // Get recent instructors (last 5)
        $recentInstructors = $this->instructorModel
            ->where('school_id', $schoolId)
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->findAll();
        
        // Get recent students (last 5)
        $recentStudents = $this->studentModel
            ->where('school_id', $schoolId)
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->findAll();
        
        // Get unread messages count
        $userId = session('user_id');
        $unreadMessages = $this->messageModel->getUnreadCount($userId);
        
        $data = [
            'title' => 'School Dashboard',
            'page_title' => 'Welcome, ' . session('username'),
            'school' => $school,
            'active_year' => $activeYear,
            'stats' => $stats,
            'recent_instructors' => $recentInstructors,
            'recent_students' => $recentStudents,
            'unread_messages' => $unreadMessages
        ];
        
        // Log dashboard view
        $this->auditService->log('view', 'dashboard', 'Viewed school dashboard');
        
        return view('school/dashboard/index', $data);
    }
    
    /**
     * School Profile
     */
    public function profile()
    {
        $schoolId = session('school_id');
        
        if (!$schoolId) {
            return redirect()->to('/login')
                ->with('error', 'School account not properly configured.');
        }
        
        $school = $this->schoolModel->find($schoolId);
        
        $data = [
            'title' => 'School Profile',
            'page_title' => 'School Information',
            'school' => $school,
            'counties' => $this->getLiberiaCounties(),
            'school_types' => ['Primary', 'Secondary', 'Combined', 'Vocational', 'College'],
            'school_categories' => $this->getSchoolCategories()
        ];
        
        return view('school/profile/index', $data);
    }
    
    /**
     * Update School Profile
     */
    public function updateProfile()
    {
        $schoolId = session('school_id');
        
        if (!$schoolId) {
            return redirect()->back()->with('error', 'Invalid school account.');
        }
        
        $rules = [
            'school_name' => 'required|min_length[3]|max_length[200]',
            'school_type' => 'required',
            'category' => 'required|in_list[Public,Private,Faith Based,Others]',
            'phone' => 'permit_empty|max_length[20]',
            'email' => 'permit_empty|valid_email',
            'county' => 'permit_empty|max_length[100]',
            'district' => 'permit_empty|max_length[100]',
            'principal_name' => 'permit_empty|max_length[100]',
            'address' => 'permit_empty|max_length[255]'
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
            'county' => $this->request->getPost('county'),
            'district' => $this->request->getPost('district'),
            'principal_name' => $this->request->getPost('principal_name'),
            'address' => $this->request->getPost('address')
        ];
        
        if ($this->schoolModel->update($schoolId, $data)) {
            $this->auditService->logUpdate('school', $schoolId, 'Updated school profile');
            return redirect()->back()->with('success', 'Profile updated successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to update profile.');
        }
    }
    
    /**
     * Upload School Logo
     */
    public function uploadLogo()
    {
        $schoolId = session('school_id');
        
        if (!$schoolId) {
            return redirect()->back()->with('error', 'Invalid school account.');
        }
        
        $school = $this->schoolModel->find($schoolId);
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
        $newName = 'school_' . $schoolId . '_' . time() . '.' . $extension;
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
        $this->schoolModel->update($schoolId, ['logo' => $newName]);
        
        $this->auditService->logUpload('school', $schoolId, 'Uploaded school logo');
        
        return redirect()->back()->with('success', 'Logo uploaded successfully.');
    }
    
    /**
     * Change Password
     */
    public function changePassword()
    {
        $data = [
            'title' => 'Change Password',
            'page_title' => 'Change Account Password'
        ];
        
        return view('school/profile/change_password', $data);
    }
    
    /**
     * Update Password
     */
    public function updatePassword()
    {
        $rules = [
            'current_password' => 'required',
            'new_password' => 'required|min_length[8]',
            'confirm_password' => 'required|matches[new_password]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $userId = session('user_id');
        $userModel = model('App\Models\UserModel');
        $user = $userModel->find($userId);
        
        // Verify current password
        if (!$userModel->verifyPassword($this->request->getPost('current_password'), $user->password_hash)) {
            return redirect()->back()->with('error', 'Current password is incorrect.');
        }
        
        // Update password
        $newPassword = $this->request->getPost('new_password');
        $userModel->update($userId, [
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);
        
        $this->auditService->logUpdate('user', $userId, 'Changed password');
        
        return redirect()->back()->with('success', 'Password changed successfully.');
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
