<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditTrailModel extends Model
{
    protected $table = 'audit_trails';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'user_id',
        'action',
        'module',
        'record_id',
        'description',
        'ip_address',
        'user_agent'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = false;

    /**
     * Log an audit entry
     */
    public function log($userId, $action, $module, $description = null, $recordId = null)
    {
        $data = [
            'user_id' => $userId,
            'action' => $action,
            'module' => $module,
            'record_id' => $recordId,
            'description' => $description,
            'ip_address' => service('request')->getIPAddress(),
            'user_agent' => service('request')->getUserAgent()->getAgentString()
        ];

        // Use direct table insert to avoid any issues with Model insert handling
        return $this->db->table($this->table)->insert($data);
    }

    /**
     * Get audit logs with user details
     */
    public function getAuditLogs($limit = 100, $offset = 0, $filters = [])
    {
        $builder = $this->select('audit_trails.*, users.username, users.email')
            ->join('users', 'users.id = audit_trails.user_id', 'left');
        
        if (!empty($filters['action'])) {
            $builder->where('audit_trails.action', $filters['action']);
        }
        
        if (!empty($filters['module'])) {
            $builder->where('audit_trails.module', $filters['module']);
        }
        
        if (!empty($filters['user_id'])) {
            $builder->where('audit_trails.user_id', $filters['user_id']);
        }
        
        if (!empty($filters['date_from'])) {
            $builder->where('audit_trails.created_at >=', $filters['date_from'] . ' 00:00:00');
        }
        
        if (!empty($filters['date_to'])) {
            $builder->where('audit_trails.created_at <=', $filters['date_to'] . ' 23:59:59');
        }
        
        return $builder->orderBy('audit_trails.created_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    /**
     * Count audit logs with filters
     */
    public function countAuditLogs($filters = [])
    {
        $builder = $this;
        
        if (!empty($filters['action'])) {
            $builder->where('action', $filters['action']);
        }
        
        if (!empty($filters['module'])) {
            $builder->where('module', $filters['module']);
        }
        
        if (!empty($filters['user_id'])) {
            $builder->where('user_id', $filters['user_id']);
        }
        
        if (!empty($filters['date_from'])) {
            $builder->where('created_at >=', $filters['date_from'] . ' 00:00:00');
        }
        
        if (!empty($filters['date_to'])) {
            $builder->where('created_at <=', $filters['date_to'] . ' 23:59:59');
        }
        
        return $builder->countAllResults();
    }

    /**
     * Get audit logs by user
     */
    public function getByUser($userId, $limit = 50)
    {
        return $this->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get audit logs by module
     */
    public function getByModule($module, $limit = 50)
    {
        return $this->where('module', $module)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get audit logs by action
     */
    public function getByAction($action, $limit = 50)
    {
        return $this->where('action', $action)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get recent activities
     */
    public function getRecentActivities($limit = 10)
    {
        return $this->select('audit_trails.*, users.username')
            ->join('users', 'users.id = audit_trails.user_id', 'left')
            ->orderBy('audit_trails.created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Count by action
     */
    public function countByAction($action)
    {
        return $this->where('action', $action)->countAllResults();
    }

    /**
     * Count by module
     */
    public function countByModule($module)
    {
        return $this->where('module', $module)->countAllResults();
    }

    /**
     * Get activity summary by date
     */
    public function getActivitySummary($days = 7)
    {
        $date = date('Y-m-d', strtotime("-$days days"));
        
        return $this->select('DATE(created_at) as date, COUNT(*) as total')
            ->where('created_at >=', $date)
            ->groupBy('DATE(created_at)')
            ->orderBy('date', 'ASC')
            ->findAll();
    }

    /**
     * Get activity by hour (for today)
     */
    public function getActivityByHour()
    {
        return $this->select('HOUR(created_at) as hour, COUNT(*) as total')
            ->where('DATE(created_at)', date('Y-m-d'))
            ->groupBy('HOUR(created_at)')
            ->orderBy('hour', 'ASC')
            ->findAll();
    }

    /**
     * Get popular actions
     */
    public function getPopularActions($limit = 5)
    {
        return $this->select('action, COUNT(*) as total')
            ->groupBy('action')
            ->orderBy('total', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get popular modules
     */
    public function getPopularModules($limit = 5)
    {
        return $this->select('module, COUNT(*) as total')
            ->where('module !=', null)
            ->where('module !=', '')
            ->groupBy('module')
            ->orderBy('total', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get user activity ranking
     */
    public function getUserActivityRanking($limit = 10)
    {
        return $this->select('user_id, users.username, COUNT(*) as total')
            ->join('users', 'users.id = audit_trails.user_id', 'left')
            ->where('user_id !=', null)
            ->groupBy('user_id')
            ->orderBy('total', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}