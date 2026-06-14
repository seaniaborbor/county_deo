<?php

namespace App\Controllers\School;

use App\Controllers\BaseController;
use App\Models\MessageModel;
use App\Models\UserModel;
use App\Models\SchoolModel;
use App\Services\AuditService;

class MessageController extends BaseController
{
    protected $messageModel;
    protected $userModel;
    protected $schoolModel;
    protected $auditService;
    
    public function __construct()
    {
        $this->messageModel = new MessageModel();
        $this->userModel = new UserModel();
        $this->schoolModel = new SchoolModel();
        $this->auditService = new AuditService();
    }
    
    /**
     * Display inbox
     */
    public function index()
    {
        $userId = session('user_id');
        $role = session('role');
        
        $messages = $this->messageModel->getReceivedMessages($userId);
        $stats = $this->messageModel->getMessageStats($userId);
        
        $data = [
            'title' => 'Inbox',
            'page_title' => 'Messages',
            'messages' => $messages,
            'stats' => $stats,
            'active_tab' => 'inbox'
        ];
        
        return view('school/messages/index', $data);
    }
    
    /**
     * Display sent messages
     */
    public function sent()
    {
        $userId = session('user_id');
        
        $messages = $this->messageModel->getSentMessages($userId);
        $stats = $this->messageModel->getMessageStats($userId);
        
        $data = [
            'title' => 'Sent Messages',
            'page_title' => 'Sent Messages',
            'messages' => $messages,
            'stats' => $stats,
            'active_tab' => 'sent'
        ];
        
        return view('school/messages/sent', $data);
    }
    
    /**
     * Show send message form
     */
    public function send()
    {
        $role = session('role');
        
        // Get recipients based on role
        if ($role == 'super_admin') {
            // Get all school admins
            $schoolAdminRole = model('App\Models\RoleModel')->where('role_name', 'school_admin')->first();
            if ($schoolAdminRole) {
                $recipients = $this->userModel->select('users.id, users.username, users.email')
                    ->join('user_roles', 'user_roles.user_id = users.id')
                    ->where('user_roles.role_id', $schoolAdminRole->id)
                    ->findAll();
            } else {
                $recipients = [];
            }
        } else {
            // Get super admins only
            $superAdminRole = model('App\Models\RoleModel')->where('role_name', 'super_admin')->first();
            if ($superAdminRole) {
                $recipients = $this->userModel->select('users.id, users.username, users.email')
                    ->join('user_roles', 'user_roles.user_id = users.id')
                    ->where('user_roles.role_id', $superAdminRole->id)
                    ->findAll();
            } else {
                $recipients = [];
            }
        }
        
        $data = [
            'title' => 'Send Message',
            'page_title' => 'Compose New Message',
            'recipients' => $recipients
        ];
        
        return view('school/messages/send', $data);
    }
    
    /**
     * Store and send message
     */
    public function store()
    {
        $rules = [
            'recipients' => 'required',
            'subject' => 'required|min_length[3]|max_length[200]',
            'message' => 'required|min_length[5]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $senderId = session('user_id');
        $recipientIds = $this->request->getPost('recipients');
        $subject = $this->request->getPost('subject');
        $message = $this->request->getPost('message');
        $sendEmail = $this->request->getPost('send_email') == 'on';
        
        // Ensure recipients is array
        if (!is_array($recipientIds)) {
            $recipientIds = [$recipientIds];
        }
        
        // Send message
        $messageId = $this->messageModel->sendMessage($senderId, $recipientIds, $subject, $message);
        
        if ($messageId) {
            // Log audit
            $this->auditService->logCreate('message', $messageId, 'Sent message to ' . count($recipientIds) . ' recipients');
            
            // Send email notifications if enabled
            if ($sendEmail) {
                $this->sendEmailNotifications($recipientIds, $subject, $message);
            }
            
            return redirect()->to('/school/messages/sent')
                ->with('success', 'Message sent successfully to ' . count($recipientIds) . ' recipient(s).');
        } else {
            return redirect()->back()
                ->with('error', 'Failed to send message.')
                ->withInput();
        }
    }
    
    /**
     * View message details
     */
    public function view($id = null)
    {
        $userId = session('user_id');
        $message = $this->messageModel->getMessageDetails($id, $userId);
        
        if (!$message) {
            return redirect()->to('/school/messages')
                ->with('error', 'Message not found.');
        }
        
        $data = [
            'title' => 'View Message',
            'page_title' => 'Message Details',
            'message' => $message
        ];
        
        return view('school/messages/view', $data);
    }
    
    /**
     * Delete message
     */
    public function delete($id = null)
    {
        $userId = session('user_id');
        
        if ($this->messageModel->deleteForUser($id, $userId)) {
            $this->auditService->logDelete('message', $id, 'Deleted message');
            return $this->response->setJSON(['success' => true, 'message' => 'Message deleted successfully.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete message.']);
        }
    }
    
    /**
     * Archive message
     */
    public function archive($id = null)
    {
        $message = $this->messageModel->find($id);
        
        if (!$message || $message->sender_id != session('user_id')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Message not found.']);
        }
        
        if ($this->messageModel->archiveMessage($id)) {
            $this->auditService->logUpdate('message', $id, 'Archived message');
            return $this->response->setJSON(['success' => true, 'message' => 'Message archived successfully.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to archive message.']);
        }
    }
    
    /**
     * Send email notifications to recipients
     */
    private function sendEmailNotifications($recipientIds, $subject, $message)
    {
        $emailLogModel = model('App\Models\EmailLogModel');
        $settingModel = new \App\Models\SettingModel();
        $fromEmail = $settingModel->getSetting('mail_from_email');
        $fromName = $settingModel->getSetting('mail_from_name');
        
        foreach ($recipientIds as $recipientId) {
            $user = $this->userModel->find($recipientId);
            
            if ($user && $user->email) {
                $email = service('email');
                // Ensure from address is set from system settings
                if (method_exists($email, 'setFrom') && $fromEmail) {
                    $email->setFrom($fromEmail, $fromName ?: null);
                }
                // Prefer HTML messages
                if (method_exists($email, 'setMailType')) {
                    $email->setMailType('html');
                }
                $email->setTo($user->email);
                $email->setSubject('New Message: ' . $subject);
                
                $emailMessage = view('emails/message_notification', [
                    'recipient_name' => $user->username,
                    'subject' => $subject,
                    'message' => $message,
                    'login_url' => site_url('login')
                ]);
                
                $email->setMessage($emailMessage);
                
                $logId = $emailLogModel->logEmail($user->email, $subject, $emailMessage, 'queued');
                
                if ($email->send()) {
                    $emailLogModel->updateStatus($logId, 'sent');
                } else {
                    $emailLogModel->updateStatus($logId, 'failed', $email->printDebugger(['headers']));
                }
            }
        }
    }
}