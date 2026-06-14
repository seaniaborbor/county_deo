<?php

namespace App\Models;

use CodeIgniter\Model;

class PermissionModel extends Model
{
    protected $table = 'permissions';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'permission_name',
        'permission_description',
        'module'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'permission_name' => 'required|min_length[3]|max_length[100]|is_unique[permissions.permission_name,id,{id}]',
    ];

    /**
     * Get permissions by module
     */
    public function getPermissionsByModule($module)
    {
        return $this->where('module', $module)->findAll();
    }

    /**
     * Get all modules with their permissions
     */
    public function getPermissionsGroupedByModule()
    {
        $permissions = $this->orderBy('module', 'ASC')->orderBy('permission_name', 'ASC')->findAll();
        
        $grouped = [];
        foreach ($permissions as $permission) {
            $module = $permission->module ?? 'General';
            if (!isset($grouped[$module])) {
                $grouped[$module] = [];
            }
            $grouped[$module][] = $permission;
        }
        
        return $grouped;
    }

    /**
     * Check if role has permission
     */
    public function roleHasPermission($roleId, $permissionName)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('role_permissions');
        $builder->select('role_permissions.*');
        $builder->join('permissions', 'permissions.id = role_permissions.permission_id');
        $builder->where('role_permissions.role_id', $roleId);
        $builder->where('permissions.permission_name', $permissionName);
        
        return $builder->get()->getRow() !== null;
    }
}