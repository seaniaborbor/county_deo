<?php

namespace App\Models;

use CodeIgniter\Model;

class EmailLogModel extends Model
{
    protected $table = 'email_logs';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'recipient_email',
        'subject',
        'message',
        'status',
        'error_message',
        'sent_at'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = false;

    /**
     * Log email attempt
     */
    public function logEmail($recipientEmail, $subject, $message, $status = 'queued', $errorMessage = null)
    {
        return $this->insert([
            'recipient_email' => $recipientEmail,
            'subject' => $subject,
            'message' => $message,
            'status' => $status,
            'error_message' => $errorMessage,
            'sent_at' => $status == 'sent' ? date('Y-m-d H:i:s') : null
        ]);
    }

    /**
     * Update email status
     */
    public function updateStatus($id, $status, $errorMessage = null)
    {
        $data = ['status' => $status];
        
        if ($errorMessage) {
            $data['error_message'] = $errorMessage;
        }
        
        if ($status == 'sent') {
            $data['sent_at'] = date('Y-m-d H:i:s');
        }
        
        return $this->update($id, $data);
    }

    /**
     * Get email logs by recipient
     */
    public function getByRecipient($email, $limit = 50)
    {
        return $this->where('recipient_email', $email)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get failed emails
     */
    public function getFailedEmails($limit = 100)
    {
        return $this->where('status', 'failed')
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}