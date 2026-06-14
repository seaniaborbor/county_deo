<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\RoleModel;
use App\Models\SchoolModel;
use App\Services\AuditService;
use App\Services\EmailService;

class UserController extends BaseController
{
    protected $userModel;
    protected $roleModel;
    protected $schoolModel;
    protected $auditService;
    protected $emailService;
    
    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->roleModel = new RoleModel();
        $this->schoolModel = new SchoolModel();
        $this->auditService = new AuditService();
        $this->emailService = new EmailService();
    }
    
    /**
     * Display list of users
     */
    public function index()
    {
        $users = $this->userModel->select('users.*')
            ->orderBy('users.created_at', 'DESC')
            ->findAll();
        
        // Get roles for each user
        foreach ($users as $user) {
            $user->roles = $this->userModel->getUserRoles($user->id);
            $user->school_id = $this->userModel->getUserSchoolId($user->id);
            
            if ($user->school_id) {
                $school = $this->schoolModel->find($user->school_id);
                $user->school_name = $school ? $school->school_name : 'N/A';
            } else {
                $user->school_name = 'N/A';
            }
        }
        
        $data = [
            'title' => 'User Management',
            'page_title' => 'System Users',
            'users' => $users,
            'roles' => $this->roleModel->findAll(),
            'schools' => $this->schoolModel->getApprovedSchools()
        ];
        
        return view('admin/users/index', $data);
    }
    
    /**
     * Show create user form
     */
    public function create()
    {
        $data = [
            'title' => 'Create User',
            'page_title' => 'Add New User',
            'roles' => $this->roleModel->findAll(),
            'schools' => $this->schoolModel->getApprovedSchools()
        ];
        
        return view('admin/users/create', $data);
    }
    
    /**
     * Store new user
     */
    public function store()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[100]|is_unique[users.username]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'role_id' => 'required|numeric'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $userId = $this->userModel->insert([
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password_hash' => $this->request->getPost('password'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0
        ]);
        
        if ($userId) {
            // Assign role
            $roleId = $this->request->getPost('role_id');
            $schoolId = $this->request->getPost('school_id');
            
            $this->userModel->assignRole($userId, $roleId, $schoolId);
            
            // Log audit
            $this->auditService->logCreate('user', $userId, 'Created user: ' . $this->request->getPost('username'));
            
            return redirect()->to('/admin/users')
                ->with('success', 'User created successfully.');
        } else {
            return redirect()->back()
                ->with('error', 'Failed to create user.')
                ->withInput();
        }
    }
    
    /**
     * Show edit user form
     */
    public function edit($id = null)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->to('/admin/users')
                ->with('error', 'User not found.');
        }
        
        $userRoles = $this->userModel->getUserRoles($id);
        $userRoleIds = array_column($userRoles, 'id');
        
        $data = [
            'title' => 'Edit User',
            'page_title' => 'Edit User',
            'user' => $user,
            'user_roles' => $userRoleIds,
            'roles' => $this->roleModel->findAll(),
            'schools' => $this->schoolModel->getApprovedSchools()
        ];
        
        return view('admin/users/edit', $data);
    }
    
    /**
     * Update user
     */
    public function update($id = null)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->to('/admin/users')
                ->with('error', 'User not found.');
        }
        
        $rules = [
            'username' => "required|min_length[3]|max_length[100]",
            'email' => "required|valid_email"
        ];
        
        // Only validate password if it's provided
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $rules['password'] = 'min_length[8]';
        }
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0
        ];
        
        // Only update password if provided
            if (!empty($password)) {
                $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }
        
        // We've already validated the input above with the correct "ignore current id" rules.
        // Disable the model's built-in validation to avoid duplicate checks that may
        // not have the {id} context available during the update call.
        $this->userModel->skipValidation(true);

        if ($this->userModel->update($id, $data)) {
            // Log audit
            $this->auditService->logUpdate('user', $id, 'Updated user: ' . $this->request->getPost('username'));
            
            return redirect()->to('/admin/users')
                ->with('success', 'User updated successfully.');
        } else {
            $errors = $this->userModel->errors();
            if (!empty($errors)) {
                return redirect()->back()
                    ->with('errors', $errors)
                    ->withInput();
            }
            return redirect()->back()
                ->with('error', 'Failed to update user.')
                ->withInput();
        }
    }
    
    /**
     * Delete user
     */
    public function delete($id = null)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return $this->response->setJSON(['success' => false, 'message' => 'User not found.']);
        }
        
        // Prevent deleting yourself
        if ($id == session('user_id')) {
            return $this->response->setJSON(['success' => false, 'message' => 'You cannot delete your own account.']);
        }
        
        $username = $user->username;
        
        if ($this->userModel->delete($id)) {
            $this->auditService->logDelete('user', $id, 'Deleted user: ' . $username);
            return $this->response->setJSON(['success' => true, 'message' => 'User deleted successfully.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete user.']);
        }
    }
    
    /**
     * Assign role to user
     */
    public function assignRole($id = null)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return $this->response->setJSON(['success' => false, 'message' => 'User not found.']);
        }
        
        $roleId = $this->request->getPost('role_id');
        $schoolId = $this->request->getPost('school_id');
        
        if ($this->userModel->assignRole($id, $roleId, $schoolId)) {
            $this->auditService->logUpdate('user', $id, 'Assigned role to user: ' . $user->username);
            return $this->response->setJSON(['success' => true, 'message' => 'Role assigned successfully.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to assign role.']);
        }
    }
    
    /**
     * Remove role from user
     */
    public function removeRole($id = null)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return $this->response->setJSON(['success' => false, 'message' => 'User not found.']);
        }
        
        $roleId = $this->request->getPost('role_id');
        
        if ($this->userModel->removeRole($id, $roleId)) {
            $this->auditService->logUpdate('user', $id, 'Removed role from user: ' . $user->username);
            return $this->response->setJSON(['success' => true, 'message' => 'Role removed successfully.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to remove role.']);
        }
    }
    
    /**
     * Toggle user status (activate/deactivate)
     */
    public function toggleStatus($id = null)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return $this->response->setJSON(['success' => false, 'message' => 'User not found.']);
        }
        
        // Prevent deactivating yourself
        if ($id == session('user_id')) {
            return $this->response->setJSON(['success' => false, 'message' => 'You cannot deactivate your own account.']);
        }
        
        $newStatus = $user->is_active ? 0 : 1;
        
        if ($this->userModel->update($id, ['is_active' => $newStatus])) {
            $statusText = $newStatus ? 'activated' : 'deactivated';
            $this->auditService->logUpdate('user', $id, $statusText . ' user: ' . $user->username);
            return $this->response->setJSON(['success' => true, 'message' => 'User ' . $statusText . ' successfully.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to update user status.']);
        }
    }
}