<?php

namespace App\Services;

use App\Models\SettingModel;

class EmailService
{
    protected $settingModel;
    protected $email;
    
    public function __construct()
    {
        $this->settingModel = new SettingModel();
        $this->email = \Config\Services::email();
    }
    
    /**
     * Load email settings from database
     */
    public function loadSettings()
    {
        $settings = $this->settingModel->getAllSettings();
        
        $config = [
            'protocol' => $settings['mail_protocol'] ?? 'smtp',
            'SMTPHost' => $settings['mail_host'] ?? '',
            'SMTPPort' => $settings['mail_port'] ?? 587,
            'SMTPUser' => $settings['mail_username'] ?? '',
            'SMTPPass' => $settings['mail_password'] ?? '',
            'SMTPCrypto' => $settings['mail_encryption'] ?? 'tls',
            'SMTPAuth' => true,
            'mailType' => 'html',
            'charset' => 'utf-8',
            'newline' => "\r\n",
            'CRLF' => "\r\n"
        ];
        
        // Only set from email if available
        if (!empty($settings['mail_from_email'])) {
            $config['fromEmail'] = $settings['mail_from_email'];
        }
        
        if (!empty($settings['mail_from_name'])) {
            $config['fromName'] = $settings['mail_from_name'];
        }
        
        $this->email->initialize($config);
        
        return $this;
    }
    
    /**
     * Check if email is configured
     */
    public function isConfigured()
    {
        $settings = $this->settingModel->getAllSettings();
        
        $mailHost = $settings['mail_host'] ?? '';
        $mailUser = $settings['mail_username'] ?? '';
        $mailPass = $settings['mail_password'] ?? '';
        $fromEmail = $settings['mail_from_email'] ?? '';
        
        return !empty($mailHost) && !empty($fromEmail);
    }
    
    /**
     * Send email
     */
    public function send($to, $subject, $message, $from = null, $fromName = null)
    {
        // Load settings from database
        $this->loadSettings();
        
        if (!$this->isConfigured()) {
            log_message('error', 'Email not configured. Please check your email settings in admin panel.');
            return false;
        }
        
        try {
            $this->email->clear();
            
            // Set recipient
            $this->email->setTo($to);
            
            // Set subject
            $this->email->setSubject($subject);
            
            // Set message
            $this->email->setMessage($message);
            
            // Set from if provided
            if ($from) {
                $this->email->setFrom($from, $fromName);
            }
            
            // Send
            $result = $this->email->send();
            
            if (!$result) {
                log_message('error', 'Email failed: ' . $this->email->printDebugger());
            }
            
            return $result;
            
        } catch (\Exception $e) {
            log_message('error', 'Email exception: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Send test email
     */
    public function sendTest($to)
    {
        $this->loadSettings();
        
        if (!$this->isConfigured()) {
            return ['success' => false, 'message' => 'Email not configured. Please save your email settings first.'];
        }
        
        try {
            $this->email->clear();
            $this->email->setTo($to);
            $this->email->setSubject('Test Email from DEO System');
            $this->email->setMessage('
                <h3>Test Email</h3>
                <p>This is a test email from your DEO School Management System.</p>
                <p>If you received this, your email configuration is working correctly!</p>
                <hr>
                <p><strong>Configuration used:</strong></p>
                <ul>
                    <li>Host: ' . $this->email->SMTPHost . '</li>
                    <li>Port: ' . $this->email->SMTPPort . '</li>
                    <li>Encryption: ' . $this->email->SMTPCrypto . '</li>
                    <li>From Email: ' . $this->email->fromEmail . '</li>
                </ul>
            ');
            
            if ($this->email->send()) {
                return ['success' => true, 'message' => 'Test email sent successfully to ' . $to];
            } else {
                return ['success' => false, 'message' => 'Failed to send: ' . $this->email->printDebugger()];
            }
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Exception: ' . $e->getMessage()];
        }
    }
    
    /**
     * Send school approval email
     */
    public function sendSchoolApproval($school, $credentials)
    {
        $subject = 'School Application Approved - ' . SYSTEM_NAME;
        
        $message = view('emails/school_approved', [
            'school_name' => $school->school_name,
            'username' => $credentials['username'],
            'password' => $credentials['password'],
            'login_url' => site_url('login')
        ]);
        
        return $this->send($school->email, $subject, $message);
    }
    
    /**
     * Send school rejection email
     */
    public function sendSchoolRejection($school, $reason)
    {
        $subject = 'School Application Update - ' . SYSTEM_NAME;
        
        $message = view('emails/school_rejected', [
            'school_name' => $school->school_name,
            'reason' => $reason,
            'contact_url' => site_url('contact')
        ]);
        
        return $this->send($school->email, $subject, $message);
    }
    
    /**
     * Send school suspension email
     */
    public function sendSchoolSuspension($school, $reason)
    {
        $subject = 'School Account Suspension Notice - ' . SYSTEM_NAME;
        
        $message = view('emails/school_suspended', [
            'school_name' => $school->school_name,
            'reason' => $reason,
            'contact_url' => site_url('contact')
        ]);
        
        return $this->send($school->email, $subject, $message);
    }
    
    /**
     * Send school reinstatement email
     */
    public function sendSchoolReinstatement($school)
    {
        $subject = 'School Account Reinstated - ' . SYSTEM_NAME;
        
        $message = view('emails/school_reinstated', [
            'school_name' => $school->school_name,
            'login_url' => site_url('login')
        ]);
        
        return $this->send($school->email, $subject, $message);
    }
    
    /**
     * Send credentials email
     */
    public function sendCredentials($school, $username, $password)
    {
        $subject = 'Your School Admin Credentials - ' . SYSTEM_NAME;
        
        $message = view('emails/school_credentials', [
            'school_name' => $school->school_name,
            'username' => $username,
            'password' => $password,
            'login_url' => site_url('login')
        ]);
        
        return $this->send($school->email, $subject, $message);
    }
}