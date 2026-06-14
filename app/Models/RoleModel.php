<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'role_name',
        'role_description',
        'is_system'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'role_name' => 'required|min_length[3]|max_length[50]|is_unique[roles.role_name,id,{id}]',
    ];

    protected $validationMessages = [
        'role_name' => [
            'required' => 'Role name is required',
            'is_unique' => 'This role name already exists'
        ]
    ];

    /**
     * Get role by name
     */
    public function getRoleByName($roleName)
    {
        return $this->where('role_name', $roleName)->first();
    }

    /**
     * Get role permissions
     */
    public function getRolePermissions($roleId)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('role_permissions');
        $builder->select('permissions.*');
        $builder->join('permissions', 'permissions.id = role_permissions.permission_id');
        $builder->where('role_permissions.role_id', $roleId);
        return $builder->get()->getResult();
    }

    /**
     * Assign permission to role
     */
    public function assignPermission($roleId, $permissionId)
    {
        $db = \Config\Database::connect();
        return $db->table('role_permissions')->insert([
            'role_id' => $roleId,
            'permission_id' => $permissionId
        ]);
    }

    /**
     * Remove permission from role
     */
    public function removePermission($roleId, $permissionId)
    {
        $db = \Config\Database::connect();
        return $db->table('role_permissions')
            ->where('role_id', $roleId)
            ->where('permission_id', $permissionId)
            ->delete();
    }

    /**
     * Get all users with this role
     */
    public function getUsersWithRole($roleId)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('user_roles');
        $builder->select('users.*');
        $builder->join('users', 'users.id = user_roles.user_id');
        $builder->where('user_roles.role_id', $roleId);
        return $builder->get()->getResult();
    }
}