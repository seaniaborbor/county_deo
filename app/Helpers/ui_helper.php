<?php

if (!function_exists('get_action_icon')) {
    /**
     * Get icon class for action type
     */
    function get_action_icon($action)
    {
        $icons = [
            'login' => 'box-arrow-in-right',
            'logout' => 'box-arrow-right',
            'create' => 'plus-circle',
            'update' => 'pencil',
            'delete' => 'trash',
            'upload' => 'cloud-upload',
            'export' => 'download',
            'import' => 'upload',
            'view' => 'eye'
        ];
        return $icons[$action] ?? 'info-circle';
    }
}

if (!function_exists('active_class')) {
    /**
     * Get active class for navigation
     */
    function active_class($segments, $return = 'active')
    {
        $request = service('request');
        $current_uri = $request->getPath();
        
        $segments = is_array($segments) ? $segments : [$segments];
        
        foreach ($segments as $segment) {
            if (strpos($current_uri, $segment) === 0) {
                return $return;
            }
        }
        
        return '';
    }
}

if (!function_exists('alert_class')) {
    /**
     * Get Bootstrap alert class for flash message type
     */
    function alert_class($type)
    {
        $classes = [
            'success' => 'alert-success',
            'error' => 'alert-danger',
            'warning' => 'alert-warning',
            'info' => 'alert-info',
        ];
        
        return $classes[$type] ?? 'alert-info';
    }
}