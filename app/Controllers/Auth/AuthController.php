<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;

class AuthController extends BaseController
{
    protected $userModel;
    protected $roleModel;
    protected $session;
    protected $auditService;
    
    public function __construct()
    {
        $this->userModel = model('App\Models\UserModel');
        $this->roleModel = model('App\Models\RoleModel');
        $this->session = service('session');
        $this->auditService = service('audit');
    }
    
    /**
     * Show login page
     */
    public function login()
    {
        // If already logged in, redirect to dashboard
        if ($this->session->has('user_id')) {
            return $this->redirectToDashboard();
        }
        
        $data = [
            'title' => 'Login',
            'system_name' => SYSTEM_NAME
        ];
        
        return view('auth/login', $data);
    }
    
    /**
     * Process login attempt
     */
    public function attemptLogin()
    {
        // Validation rules
        $rules = [
            'login' => 'required',
            'password' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $login = $this->request->getPost('login');
        $password = $this->request->getPost('password');
        $remember = $this->request->getPost('remember') === 'on';
        
        // Find user by email or username
        $user = $this->userModel->getUserByEmail($login);
        if (!$user) {
            $user = $this->userModel->getUserByUsername($login);
        }
        
        // Check if user exists
        if (!$user) {
            return redirect()->back()
                ->with('error', 'Invalid login credentials.')
                ->withInput();
        }
        
        // Check if account is active
        if (!$user->is_active) {
            return redirect()->back()
                ->with('error', 'Your account has been deactivated. Please contact administrator.')
                ->withInput();
        }
        
        // Verify password
        if (!$this->userModel->verifyPassword($password, $user->password_hash)) {
            return redirect()->back()
                ->with('error', 'Invalid login credentials.')
                ->withInput();
        }
        
        // Get user roles
        $roles = $this->userModel->getUserRoles($user->id);
        $roleNames = array_column($roles, 'role_name');
        
        // Determine primary role
        $primaryRole = 'public';
        if (in_array(ROLE_SUPER_ADMIN, $roleNames)) {
            $primaryRole = ROLE_SUPER_ADMIN;
        } elseif (in_array(ROLE_SCHOOL_ADMIN, $roleNames)) {
            $primaryRole = ROLE_SCHOOL_ADMIN;
        }
        
        // Get school ID if school admin
        $schoolId = null;
        if ($primaryRole === ROLE_SCHOOL_ADMIN) {
            $schoolId = $this->userModel->getUserSchoolId($user->id);
        }
        
        // Set session data
        $sessionData = [
            'user_id' => $user->id,
            'username' => $user->username,
            'email' => $user->email,
            'role' => $primaryRole,
            'roles' => $roleNames,
            'school_id' => $schoolId,
            'is_logged_in' => true
        ];
        
        $this->session->set($sessionData);
        
        // Update last login
        $ipAddress = $this->request->getIPAddress();
        $this->userModel->updateLastLogin($user->id, $ipAddress);
        
        // Handle remember me
        if ($remember) {
            $rememberToken = bin2hex(random_bytes(32));
            $this->userModel->update($user->id, ['remember_token' => $rememberToken]);
            
            // Set cookie for 30 days
            setcookie('remember_token', $rememberToken, time() + (86400 * 30), '/', '', true, true);
        }

        $this->auditService->logLogin('User logged in from IP: ' . $this->request->getIPAddress());

        
        // Redirect to dashboard
        return $this->redirectToDashboard();
    }
    
    /**
     * Logout user
     */
    public function logout()
    {
        // Clear remember me cookie
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/');
        }
        
        // Clear remember token from database
        if ($this->session->has('user_id')) {
            $this->userModel->update($this->session->get('user_id'), ['remember_token' => null]);
        }
        
        // Destroy session
        $this->session->destroy();

        $this->auditService->logLogout('User logged out');
        
        return redirect()->to('/login')
            ->with('success', 'You have been logged out successfully.');
    }
    
    /**
     * Show forgot password page
     */
    public function forgotPassword()
    {
        $data = [
            'title' => 'Forgot Password',
            'system_name' => SYSTEM_NAME
        ];
        
        return view('auth/forgot_password', $data);
    }
    
    /**
     * Process forgot password request
     */
    public function attemptForgot()
    {
        $rules = [
            'email' => 'required|valid_email'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $email = $this->request->getPost('email');
        
        // Check if user exists
        $user = $this->userModel->getUserByEmail($email);
        
        if (!$user) {
            // Don't reveal that email doesn't exist for security
            return redirect()->back()
                ->with('success', 'If your email address exists in our system, you will receive a password reset link.');
        }
        
        // Generate reset token
        $token = $this->userModel->setResetToken($email);
        
        if ($token) {
            // Send email with reset link
            $emailService = service('email');
            // Prepare email with system From and HTML type
            $this->prepareEmail($emailService);
            $resetLink = site_url('reset-password/' . $token);
            
            $emailService->setTo($email);
            $emailService->setSubject('Password Reset Request - ' . SYSTEM_NAME);
            $emailService->setMessage(view('emails/password_reset', ['reset_link' => $resetLink, 'name' => $user->username]));
            $emailService->send();
            
            // Log email in database
            $emailLogModel = model('App\Models\EmailLogModel');
            $emailLogModel->insert([
                'recipient_email' => $email,
                'subject' => 'Password Reset Request',
                'message' => view('emails/password_reset', ['reset_link' => $resetLink, 'name' => $user->username]),
                'status' => 'sent',
                'sent_at' => date('Y-m-d H:i:s')
            ]);
        }
        
        return redirect()->back()
            ->with('success', 'If your email address exists in our system, you will receive a password reset link.');
    }
    
    /**
     * Show reset password page
     */
    public function resetPassword($token)
    {
        // Verify token
        $user = $this->userModel->getUserByResetToken($token);
        
        if (!$user) {
            return redirect()->to('/forgot-password')
                ->with('error', 'Invalid or expired password reset link. Please request a new one.');
        }
        
        $data = [
            'title' => 'Reset Password',
            'token' => $token,
            'system_name' => SYSTEM_NAME
        ];
        
        return view('auth/reset_password', $data);
    }
    
    /**
     * Process password reset
     */
    public function attemptReset($token)
    {
        // Verify token
        $user = $this->userModel->getUserByResetToken($token);
        
        if (!$user) {
            return redirect()->to('/forgot-password')
                ->with('error', 'Invalid or expired password reset link. Please request a new one.');
        }
        
        $rules = [
            'password' => 'required|min_length[8]',
            'confirm_password' => 'required|matches[password]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $newPassword = $this->request->getPost('password');
        
        // Update password
        $this->userModel->updatePassword($user->id, $newPassword);
        
        return redirect()->to('/login')
            ->with('success', 'Your password has been reset successfully. Please login with your new password.');
    }
    
    /**
     * Redirect user to appropriate dashboard
     */
    private function redirectToDashboard()
    {
        $role = $this->session->get('role');
        
        if ($role === 'super_admin') {
            return redirect()->to('/admin/dashboard');
        } elseif ($role === 'school_admin') {
            return redirect()->to('/school/dashboard');
        }
        
        return redirect()->to('/');
    }
    
    /**
     * Check remember me token (to be called in filter)
     */
    public function checkRememberToken()
    {
        if ($this->session->has('user_id')) {
            return;
        }
        
        if (isset($_COOKIE['remember_token'])) {
            $token = $_COOKIE['remember_token'];
            $user = $this->userModel->where('remember_token', $token)->first();
            
            if ($user && $user->is_active) {
                // Auto login user
                $roles = $this->userModel->getUserRoles($user->id);
                $roleNames = array_column($roles, 'role_name');
                
                $primaryRole = 'public';
                if (in_array(ROLE_SUPER_ADMIN, $roleNames)) {
                    $primaryRole = ROLE_SUPER_ADMIN;
                } elseif (in_array(ROLE_SCHOOL_ADMIN, $roleNames)) {
                    $primaryRole = ROLE_SCHOOL_ADMIN;
                }
                
                $schoolId = null;
                if ($primaryRole === ROLE_SCHOOL_ADMIN) {
                    $schoolId = $this->userModel->getUserSchoolId($user->id);
                }
                
                $this->session->set([
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'role' => $primaryRole,
                    'roles' => $roleNames,
                    'school_id' => $schoolId,
                    'is_logged_in' => true
                ]);
            }
        }
    }
}