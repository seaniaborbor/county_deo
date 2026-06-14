<?php

use Config\Services;

if (!function_exists('log_audit')) {
    /**
     * Log an audit trail entry
     */
    function log_audit($action, $module, $description = null, $record_id = null)
    {
        $auditService = Services::auditService();
        $auditService->log($action, $module, $description, $record_id);
    }
}

if (!function_exists('get_user_ip')) {
    /**
     * Get user's IP address
     */
    function get_user_ip()
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }
        
        return $ip;
    }
}

if (!function_exists('get_user_agent')) {
    /**
     * Get user's browser user agent
     */
    function get_user_agent()
    {
        return $_SERVER['HTTP_USER_AGENT'] ?? '';
    }
}