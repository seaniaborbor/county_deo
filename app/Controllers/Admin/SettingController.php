<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;
use App\Services\AuditService;

class SettingController extends BaseController
{
    protected $settingModel;
    protected $auditService;
    
    public function __construct()
    {
        $this->settingModel = new SettingModel();
        $this->auditService = new AuditService();
    }
    
    /**
     * Display settings page
     */
    public function index()
    {
        // Check permission
        if (!has_permission('settings.view')) {
            return redirect()->back()->with('error', 'You do not have permission to view settings.');
        }
        
        $data = [
            'title' => 'System Settings',
            'page_title' => 'System Configuration',
            'settings' => $this->settingModel->getAllSettings()
        ];
        
        return view('admin/settings/index', $data);
    }
    
    /**
     * Update general settings
     */
    public function updateGeneral()
    {
        if (!has_permission('settings.edit')) {
            return redirect()->back()->with('error', 'You do not have permission to update settings.');
        }
        
        $rules = [
            'system_name' => 'required|min_length[3]|max_length[100]',
            'system_short_name' => 'required|min_length[2]|max_length[20]',
            'district_name' => 'required|min_length[3]|max_length[100]',
            'district_phone' => 'permit_empty|max_length[20]',
            'district_email' => 'permit_empty|valid_email'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        // Update settings
        $this->settingModel->setSetting('system_name', $this->request->getPost('system_name'));
        $this->settingModel->setSetting('system_short_name', $this->request->getPost('system_short_name'));
        $this->settingModel->setSetting('district_name', $this->request->getPost('district_name'));
        $this->settingModel->setSetting('district_office_address', $this->request->getPost('district_office_address'));
        $this->settingModel->setSetting('district_phone', $this->request->getPost('district_phone'));
        $this->settingModel->setSetting('district_email', $this->request->getPost('district_email'));
        $this->settingModel->setSetting('footer_copyright', $this->request->getPost('footer_copyright'));
        
        // Log audit
        $this->auditService->logUpdate('settings', 0, 'Updated general settings');
        
        return redirect()->back()->with('success', 'General settings updated successfully.');
    }
    
    /**
     * Update email settings
     */
    public function updateEmail()
    {
        if (!has_permission('settings.edit')) {
            return redirect()->back()->with('error', 'You do not have permission to update settings.');
        }
        
        $rules = [
            'mail_host' => 'required|max_length[255]',
            'mail_port' => 'required|numeric',
            'mail_from_email' => 'required|valid_email',
            'mail_from_name' => 'required|max_length[100]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        // Update email settings
        $this->settingModel->setSetting('mail_protocol', $this->request->getPost('mail_protocol'));
        $this->settingModel->setSetting('mail_host', $this->request->getPost('mail_host'));
        $this->settingModel->setSetting('mail_port', $this->request->getPost('mail_port'));
        $this->settingModel->setSetting('mail_username', $this->request->getPost('mail_username'));
        $this->settingModel->setSetting('mail_password', $this->request->getPost('mail_password'));
        $this->settingModel->setSetting('mail_encryption', $this->request->getPost('mail_encryption'));
        $this->settingModel->setSetting('mail_from_email', $this->request->getPost('mail_from_email'));
        $this->settingModel->setSetting('mail_from_name', $this->request->getPost('mail_from_name'));
        
        // Log audit
        $this->auditService->logUpdate('settings', 0, 'Updated email settings');

        // Reset shared email service so new settings take effect immediately
        if (method_exists('\CodeIgniter\\Config\\BaseService', 'resetSingle')) {
            \CodeIgniter\Config\BaseService::resetSingle('email');
        }

        return redirect()->back()->with('success', 'Email settings updated successfully.');
    }
    
    /**
     * Update upload settings
     */
    public function updateUpload()
    {
        if (!has_permission('settings.edit')) {
            return redirect()->back()->with('error', 'You do not have permission to update settings.');
        }
        
        $rules = [
            'max_logo_size' => 'required|numeric|less_than[10485760]',
            'max_photo_size' => 'required|numeric|less_than[20971520]',
            'thumbnail_width' => 'required|numeric|less_than[1000]',
            'thumbnail_height' => 'required|numeric|less_than[1000]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        // Update upload settings
        $this->settingModel->setSetting('max_logo_size', $this->request->getPost('max_logo_size'));
        $this->settingModel->setSetting('max_photo_size', $this->request->getPost('max_photo_size'));
        $this->settingModel->setSetting('allowed_image_types', $this->request->getPost('allowed_image_types'));
        $this->settingModel->setSetting('thumbnail_width', $this->request->getPost('thumbnail_width'));
        $this->settingModel->setSetting('thumbnail_height', $this->request->getPost('thumbnail_height'));
        
        // Log audit
        $this->auditService->logUpdate('settings', 0, 'Updated upload settings');
        
        return redirect()->back()->with('success', 'Upload settings updated successfully.');
    }
    
    /**
     * Update feature toggles
     */
    public function updateFeatures()
    {
        if (!has_permission('settings.edit')) {
            return redirect()->back()->with('error', 'You do not have permission to update settings.');
        }
        
        // Update feature toggles
        $this->settingModel->setSetting('maintenance_mode', $this->request->getPost('maintenance_mode') ? '1' : '0');
        $this->settingModel->setSetting('public_verification_enabled', $this->request->getPost('public_verification_enabled') ? '1' : '0');
        $this->settingModel->setSetting('school_registration_enabled', $this->request->getPost('school_registration_enabled') ? '1' : '0');
        $this->settingModel->setSetting('csv_import_enabled', $this->request->getPost('csv_import_enabled') ? '1' : '0');
        
        // Update security settings
        $this->settingModel->setSetting('login_attempts', $this->request->getPost('login_attempts'));
        $this->settingModel->setSetting('session_timeout', $this->request->getPost('session_timeout'));
        $this->settingModel->setSetting('per_page', $this->request->getPost('per_page'));
        
        // Log audit
        $this->auditService->logUpdate('settings', 0, 'Updated feature settings');
        
        return redirect()->back()->with('success', 'Feature settings updated successfully.');
    }
    
    /**
     * Upload system logo
     */
    public function uploadLogo()
    {
        if (!has_permission('settings.edit')) {
            return redirect()->back()->with('error', 'You do not have permission to update settings.');
        }
        
        $file = $this->request->getFile('system_logo');
        
        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'Please select a valid image file.');
        }
        
        $maxSize = $this->settingModel->getSetting('max_logo_size', 2097152);
        $allowedTypes = explode(',', $this->settingModel->getSetting('allowed_image_types', 'jpg,jpeg,png'));
        
        // Validate file
        if ($file->getSize() > $maxSize) {
            return redirect()->back()->with('error', 'File size exceeds limit. Maximum ' . ($maxSize / 1024 / 1024) . 'MB');
        }
        
        $extension = strtolower($file->getExtension());
        if (!in_array($extension, $allowedTypes)) {
            return redirect()->back()->with('error', 'Invalid file type. Allowed: ' . implode(', ', $allowedTypes));
        }
        
        // Generate unique filename
        $newName = 'logo_' . time() . '.' . $extension;
        $uploadPath = FCPATH . 'assets/uploads/';
        
        // Create directory if not exists
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }
        
        // Move file
        $file->move($uploadPath, $newName);
        
        // Delete old logo
        $oldLogo = $this->settingModel->getSetting('system_logo');
        if ($oldLogo && file_exists($uploadPath . $oldLogo)) {
            unlink($uploadPath . $oldLogo);
        }
        
        // Save setting
        $this->settingModel->setSetting('system_logo', $newName, 'file');
        
        // Log audit
        $this->auditService->logUpload('settings', 0, 'Uploaded system logo');
        
        return redirect()->back()->with('success', 'System logo uploaded successfully.');
    }
    
 /**
 * Test email configuration
 */
public function testEmail()
{
    if (!has_permission('settings.edit')) {
        return redirect()->back()->with('error', 'You do not have permission to test email.');
    }
    
    $testEmail = $this->request->getPost('test_email');
    
    if (!$testEmail || !filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {
        return redirect()->back()->with('error', 'Please provide a valid test email address.');
    }
    
    $emailService = new \App\Services\EmailService();
    $result = $emailService->sendTest($testEmail);
    
    if ($result['success']) {
        return redirect()->back()->with('success', $result['message']);
    } else {
        return redirect()->back()->with('error', $result['message']);
    }
}


}