<?php

namespace App\Services;

use App\Models\AuditTrailModel;

class AuditService
{
    protected $auditModel;
    protected $session;
    
    public function __construct()
    {
        $this->auditModel = new AuditTrailModel();
        $this->session = service('session');
    }
    
    /**
     * Log an action
     */
    public function log($action, $module, $description = null, $recordId = null)
    {
        $userId = $this->session->get('user_id');
        
        if (!$userId) {
            return false;
        }
        
        return $this->auditModel->log($userId, $action, $module, $description, $recordId);
    }
    
    /**
     * Log login action
     */
    public function logLogin($description = null)
    {
        return $this->log('login', 'auth', $description ?? 'User logged in');
    }
    
    /**
     * Log logout action
     */
    public function logLogout($description = null)
    {
        return $this->log('logout', 'auth', $description ?? 'User logged out');
    }
    
    /**
     * Log create action
     */
    public function logCreate($module, $recordId, $description)
    {
        return $this->log('create', $module, $description, $recordId);
    }
    
    /**
     * Log update action
     */
    public function logUpdate($module, $recordId, $description)
    {
        return $this->log('update', $module, $description, $recordId);
    }
    
    /**
     * Log delete action
     */
    public function logDelete($module, $recordId, $description)
    {
        return $this->log('delete', $module, $description, $recordId);
    }
    
    /**
     * Log upload action
     */
    public function logUpload($module, $recordId, $description)
    {
        return $this->log('upload', $module, $description, $recordId);
    }
    
    /**
     * Log export action
     */
    public function logExport($module, $description)
    {
        return $this->log('export', $module, $description);
    }
    
    /**
     * Log import action
     */
    public function logImport($module, $description)
    {
        return $this->log('import', $module, $description);
    }
    
    /**
     * Get recent activities
     */
    public function getRecentActivities($limit = 10)
    {
        return $this->auditModel->getRecentActivities($limit);
    }
    
    /**
     * Get audit logs
     */
    public function getAuditLogs($limit = 100, $offset = 0)
    {
        return $this->auditModel->getAuditLogs($limit, $offset);
    }
}