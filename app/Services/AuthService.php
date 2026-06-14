<?php

namespace App\Services;

use App\Models\UserModel;
use App\Models\PermissionModel;

class AuthService
{
    protected $userModel;
    protected $permissionModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->permissionModel = new PermissionModel();
        $this->session = service('session');
    }

    /**
     * Get current user object or null
     */
    public function getUser()
    {
        if (! $this->session) {
            return null;
        }

        $userId = $this->session->get('user_id');
        if (! $userId) {
            return null;
        }

        return $this->userModel->find($userId);
    }

    /**
     * Check if current user has a permission
     */
    public function hasPermission($permissionName)
    {
        $user = $this->getUser();
        if (! $user) {
            return false;
        }

        $roles = $this->userModel->getUserRoles($user->id);
        if (! $roles) {
            return false;
        }

        foreach ($roles as $role) {
            if ($this->permissionModel->roleHasPermission($role->id, $permissionName)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Is current user super admin
     */
    public function isSuperAdmin()
    {
        $user = $this->getUser();
        if (! $user) {
            return false;
        }

        $roles = $this->userModel->getUserRoles($user->id);
        foreach ($roles as $role) {
            if (isset($role->role_name) && $role->role_name === 'super_admin') {
                return true;
            }
        }

        return false;
    }

    /**
     * Is current user a school admin
     */
    public function isSchoolAdmin()
    {
        $user = $this->getUser();
        if (! $user) {
            return false;
        }

        $roles = $this->userModel->getUserRoles($user->id);
        foreach ($roles as $role) {
            if (isset($role->role_name) && $role->role_name === 'school_admin') {
                return true;
            }
        }

        return false;
    }

    /**
     * Get current user's school id (if school admin)
     */
    public function getSchoolId()
    {
        $user = $this->getUser();
        if (! $user) {
            return null;
        }

        return $this->userModel->getUserSchoolId($user->id);
    }
}