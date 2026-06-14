<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageRecipientModel extends Model
{
    protected $table = 'message_recipients';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'message_id',
        'recipient_id',
        'is_read',
        'read_at',
        'is_deleted'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
}