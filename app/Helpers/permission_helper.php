<?php

use Config\Services;

if (!function_exists('has_permission')) {
    /**
     * Check if current user has permission
     */
    function has_permission($permission)
    {
        $auth = Services::auth();
        if (! $auth || ! method_exists($auth, 'hasPermission')) {
            return false;
        }

        return $auth->hasPermission($permission);
    }
}

if (!function_exists('is_super_admin')) {
    /**
     * Check if current user is super admin
     */
    function is_super_admin()
    {
        $auth = Services::auth();
        if (! $auth || ! method_exists($auth, 'isSuperAdmin')) {
            return false;
        }

        return $auth->isSuperAdmin();
    }
}

if (!function_exists('is_school_admin')) {
    /**
     * Check if current user is school admin
     */
    function is_school_admin()
    {
        $auth = Services::auth();
        if (! $auth || ! method_exists($auth, 'isSchoolAdmin')) {
            return false;
        }

        return $auth->isSchoolAdmin();
    }
}

if (!function_exists('get_user_school_id')) {
    /**
     * Get current user's school ID
     */
    function get_user_school_id()
    {
        $auth = Services::auth();
        if (! $auth || ! method_exists($auth, 'getSchoolId')) {
            return null;
        }

        return $auth->getSchoolId();
    }
}