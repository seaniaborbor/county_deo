<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageModel extends Model
{
    protected $table = 'messages';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'sender_id',
        'subject',
        'message',
        'is_archived'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'subject' => 'required|min_length[3]|max_length[200]',
        'message' => 'required|min_length[5]'
    ];

    protected $validationMessages = [
        'subject' => [
            'required' => 'Subject is required',
            'min_length' => 'Subject must be at least 3 characters'
        ],
        'message' => [
            'required' => 'Message content is required',
            'min_length' => 'Message must be at least 5 characters'
        ]
    ];

    /**
     * Send a new message
     */
    public function sendMessage($senderId, $recipientIds, $subject, $message)
    {
        // Insert message
        $messageId = $this->insert([
            'sender_id' => $senderId,
            'subject' => $subject,
            'message' => $message,
            'is_archived' => 0
        ]);

        if (!$messageId) {
            return false;
        }

        // Insert recipients
        $recipientModel = model('App\Models\MessageRecipientModel');
        
        foreach ($recipientIds as $recipientId) {
            $recipientModel->insert([
                'message_id' => $messageId,
                'recipient_id' => $recipientId,
                'is_read' => 0,
                'is_deleted' => 0
            ]);
        }

        return $messageId;
    }

    /**
     * Get messages sent by user
     */
    public function getSentMessages($userId, $limit = 50, $offset = 0)
    {
        return $this->select('messages.*, COUNT(message_recipients.id) as recipient_count')
            ->join('message_recipients', 'message_recipients.message_id = messages.id', 'left')
            ->where('messages.sender_id', $userId)
            ->where('messages.is_archived', 0)
            ->groupBy('messages.id')
            ->orderBy('messages.created_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    /**
     * Get received messages for user
     */
    public function getReceivedMessages($userId, $limit = 50, $offset = 0)
    {
        $recipientModel = model('App\Models\MessageRecipientModel');
        
        return $recipientModel->select('message_recipients.*, messages.subject, messages.message, messages.sender_id, messages.created_at, users.username as sender_name')
            ->join('messages', 'messages.id = message_recipients.message_id')
            ->join('users', 'users.id = messages.sender_id')
            ->where('message_recipients.recipient_id', $userId)
            ->where('message_recipients.is_deleted', 0)
            ->orderBy('messages.created_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    /**
     * Get unread message count
     */
    public function getUnreadCount($userId)
    {
        $recipientModel = model('App\Models\MessageRecipientModel');
        
        return $recipientModel->where('recipient_id', $userId)
            ->where('is_read', 0)
            ->where('is_deleted', 0)
            ->countAllResults();
    }

    /**
     * Mark message as read
     */
    public function markAsRead($messageId, $userId)
    {
        $recipientModel = model('App\Models\MessageRecipientModel');
        
        return $recipientModel->where('message_id', $messageId)
            ->where('recipient_id', $userId)
            ->set(['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')])
            ->update();
    }

    /**
     * Delete message (soft delete for recipient)
     */
    public function deleteForUser($messageId, $userId)
    {
        $recipientModel = model('App\Models\MessageRecipientModel');
        
        return $recipientModel->where('message_id', $messageId)
            ->where('recipient_id', $userId)
            ->set(['is_deleted' => 1])
            ->update();
    }

    /**
     * Archive message for sender
     */
    public function archiveMessage($messageId)
    {
        return $this->update($messageId, ['is_archived' => 1]);
    }

    /**
     * Get message details with recipients
     */
    public function getMessageDetails($messageId, $userId)
    {
        $message = $this->select('messages.*, users.username as sender_name')
            ->join('users', 'users.id = messages.sender_id')
            ->where('messages.id', $messageId)
            ->first();

        if (!$message) {
            return null;
        }

        // Check if user is sender or recipient
        $recipientModel = model('App\Models\MessageRecipientModel');
        
        if ($message->sender_id == $userId) {
            $recipients = $recipientModel->select('message_recipients.*, users.username, users.email')
                ->join('users', 'users.id = message_recipients.recipient_id')
                ->where('message_recipients.message_id', $messageId)
                ->findAll();
            $message->recipients = $recipients;
            $message->is_sender = true;
        } else {
            $recipient = $recipientModel->where('message_id', $messageId)
                ->where('recipient_id', $userId)
                ->first();
            
            if (!$recipient) {
                return null;
            }
            
            $message->is_sender = false;
            $message->is_read = $recipient->is_read;
            $message->read_at = $recipient->read_at;
            
            // Mark as read if not already
            if (!$recipient->is_read) {
                $this->markAsRead($messageId, $userId);
                $message->is_read = 1;
            }
        }

        return $message;
    }

    /**
     * Get message count statistics
     */
    public function getMessageStats($userId)
    {
        $recipientModel = model('App\Models\MessageRecipientModel');
        
        $stats = [
            'sent' => $this->where('sender_id', $userId)->where('is_archived', 0)->countAllResults(),
            'received' => $recipientModel->where('recipient_id', $userId)->where('is_deleted', 0)->countAllResults(),
            'unread' => $recipientModel->where('recipient_id', $userId)->where('is_read', 0)->where('is_deleted', 0)->countAllResults(),
            'archived' => $this->where('sender_id', $userId)->where('is_archived', 1)->countAllResults()
        ];
        
        return $stats;
    }
}