<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class ContactController extends BaseController
{
    /**
     * Submit contact form
     */
    public function submit()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email',
            'subject' => 'required|min_length[3]|max_length[200]',
            'message' => 'required|min_length[10]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');
        $subject = $this->request->getPost('subject');
        $message = $this->request->getPost('message');
        
        // Get email settings from database
        $settingModel = new SettingModel();
        $fromEmail = $settingModel->getSetting('mail_from_email', 'noreply@deo.gov.lr');
        $fromName = $settingModel->getSetting('mail_from_name', 'DEO System');
        
        // Send email to DEO
        $emailService = service('email');
        
        // Configure email
        $config = [
            'protocol' => $settingModel->getSetting('mail_protocol', 'smtp'),
            'SMTPHost' => $settingModel->getSetting('mail_host', ''),
            'SMTPPort' => $settingModel->getSetting('mail_port', 587),
            'SMTPUser' => $settingModel->getSetting('mail_username', ''),
            'SMTPPass' => $settingModel->getSetting('mail_password', ''),
            'SMTPCrypto' => $settingModel->getSetting('mail_encryption', 'tls'),
            'mailType' => 'html',
            'charset' => 'utf-8',
        ];
        
        $emailService->initialize($config);
        $emailService->setFrom($fromEmail, $fromName);
        $emailService->setTo('info@deo.gov.lr');
        $emailService->setSubject('Contact Form: ' . $subject);
        $emailService->setMessage("
            <h3>Contact Form Submission</h3>
            <p><strong>Name:</strong> {$name}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Subject:</strong> {$subject}</p>
            <p><strong>Message:</strong></p>
            <p>{$message}</p>
            <hr>
            <p><small>Submitted from DEO website contact form</small></p>
        ");
        
        $emailService->send();
        
        // Send auto-reply to user
        $emailService->clear();
        $emailService->initialize($config);
        $emailService->setFrom($fromEmail, $fromName);
        $emailService->setTo($email);
        $emailService->setSubject('Thank you for contacting DEO');
        $emailService->setMessage("
            <h3>Thank You for Contacting Us</h3>
            <p>Dear {$name},</p>
            <p>We have received your message and will respond within 2-3 business days.</p>
            <p><strong>Your message reference:</strong> " . strtoupper(bin2hex(random_bytes(4))) . "</p>
            <p><strong>Subject:</strong> {$subject}</p>
            <p><strong>Message:</strong> {$message}</p>
            <hr>
            <p>Thank you,<br>District Education Office - Liberia</p>
        ");
        
        $emailService->send();
        
        return redirect()->to('/contact')
            ->with('success', 'Your message has been sent. We will respond shortly.');
    }
}