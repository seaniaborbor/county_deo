<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'email',
        'username',
        'password_hash',
        'reset_token',
        'reset_expires',
        'remember_token',
        'is_active',
        'last_login',
        'last_ip'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'email' => 'required|valid_email|is_unique[users.email,id,{id}]',
        'username' => 'required|min_length[3]|max_length[100]|is_unique[users.username,id,{id}]',
    ];

    protected $validationMessages = [
        'email' => [
            'required' => 'Email address is required',
            'valid_email' => 'Please provide a valid email address',
            'is_unique' => 'This email address is already registered'
        ],
        'username' => [
            'required' => 'Username is required',
            'min_length' => 'Username must be at least 3 characters',
            'is_unique' => 'This username is already taken'
        ]
    ];

    protected $skipValidation = false;

    /**
     * Hash password before insert
     */
    protected function beforeInsert(array $data)
    {
        if (isset($data['data']['password_hash'])) {
            $data['data']['password_hash'] = password_hash($data['data']['password_hash'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    /**
     * Hash password before update if provided
     */
    protected function beforeUpdate(array $data)
    {
        if (isset($data['data']['password_hash']) && !empty($data['data']['password_hash'])) {
            // Check if it's already hashed (starts with $2y$)
            if (!preg_match('/^\$2y\$/', $data['data']['password_hash'])) {
                $data['data']['password_hash'] = password_hash($data['data']['password_hash'], PASSWORD_DEFAULT);
            }
        }
        return $data;
    }

    /**
     * Verify user password
     */
    public function verifyPassword($plainPassword, $hashedPassword)
    {
        return password_verify($plainPassword, $hashedPassword);
    }

    /**
     * Get user by email
     */
    public function getUserByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    /**
     * Get user by username
     */
    public function getUserByUsername($username)
    {
        return $this->where('username', $username)->first();
    }

    /**
     * Get user by reset token
     */
    public function getUserByResetToken($token)
    {
        return $this->where('reset_token', $token)
                    ->where('reset_expires >', date('Y-m-d H:i:s'))
                    ->first();
    }

    /**
     * Update last login info
     */
    public function updateLastLogin($userId, $ipAddress)
    {
        return $this->update($userId, [
            'last_login' => date('Y-m-d H:i:s'),
            'last_ip' => $ipAddress
        ]);
    }

    /**
     * Set reset token for password recovery
     */
    public function setResetToken($email)
    {
        $user = $this->getUserByEmail($email);
        if (!$user) {
            return false;
        }

        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $this->update($user->id, [
            'reset_token' => $token,
            'reset_expires' => $expires
        ]);

        return $token;
    }

    /**
     * Clear reset token after password reset
     */
    public function clearResetToken($userId)
    {
        return $this->update($userId, [
            'reset_token' => null,
            'reset_expires' => null
        ]);
    }

    /**
     * Update password
     */
    public function updatePassword($userId, $newPassword)
    {
        return $this->update($userId, [
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
            'reset_token' => null,
            'reset_expires' => null
        ]);
    }

    /**
     * Get user roles
     */
    public function getUserRoles($userId)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('user_roles');
        $builder->select('roles.*');
        $builder->join('roles', 'roles.id = user_roles.role_id');
        $builder->where('user_roles.user_id', $userId);
        return $builder->get()->getResult();
    }

    /**
     * Assign role to user
     */
    public function assignRole($userId, $roleId, $schoolId = null)
    {
        $db = \Config\Database::connect();
        
        // Check if already exists
        $exists = $db->table('user_roles')
            ->where('user_id', $userId)
            ->where('role_id', $roleId)
            ->get()
            ->getRow();
        
        if ($exists) {
            return true;
        }
        
        return $db->table('user_roles')->insert([
            'user_id' => $userId,
            'role_id' => $roleId,
            'school_id' => $schoolId
        ]);
    }

    /**
     * Remove role from user
     */
    public function removeRole($userId, $roleId)
    {
        $db = \Config\Database::connect();
        return $db->table('user_roles')
            ->where('user_id', $userId)
            ->where('role_id', $roleId)
            ->delete();
    }

    /**
     * Get user's school ID (if school admin)
     */
    public function getUserSchoolId($userId)
    {
        $db = \Config\Database::connect();
        $result = $db->table('user_roles')
            ->select('school_id')
            ->where('user_id', $userId)
            ->where('role_id', function($builder) {
                $builder->select('id')
                    ->from('roles')
                    ->where('role_name', 'school_admin');
            })
            ->get()
            ->getRow();
        
        return $result ? $result->school_id : null;
    }
}