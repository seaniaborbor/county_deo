<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'setting_key',
        'setting_value',
        'setting_type'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'setting_key' => 'required|min_length[3]|max_length[100]|is_unique[settings.setting_key,id,{id}]',
        'setting_type' => 'required|in_list[text,textarea,number,boolean,file]'
    ];

    protected $validationMessages = [
        'setting_key' => [
            'required' => 'Setting key is required',
            'is_unique' => 'This setting key already exists'
        ]
    ];

    /**
     * Get setting value by key
     */
    public function getSetting($key, $default = null)
    {
        $setting = $this->where('setting_key', $key)->first();
        
        if (!$setting) {
            return $default;
        }
        
        $value = $setting->setting_value;
        
        // Cast based on type
        switch ($setting->setting_type) {
            case 'boolean':
                return (bool) $value;
            case 'number':
                return is_numeric($value) ? (float) $value : $default;
            default:
                return $value;
        }
    }

    /**
     * Set setting value
     */
    public function setSetting($key, $value, $type = 'text')
    {
        $existing = $this->where('setting_key', $key)->first();
        
        if ($existing) {
            return $this->update($existing->id, [
                'setting_value' => $value,
                'setting_type' => $type
            ]);
        } else {
            return $this->insert([
                'setting_key' => $key,
                'setting_value' => $value,
                'setting_type' => $type
            ]);
        }
    }

    /**
     * Get all settings as key-value array
     */
    public function getAllSettings()
    {
        $settings = $this->findAll();
        $result = [];
        
        foreach ($settings as $setting) {
            $value = $setting->setting_value;
            
            switch ($setting->setting_type) {
                case 'boolean':
                    $value = (bool) $value;
                    break;
                case 'number':
                    $value = is_numeric($value) ? (float) $value : $value;
                    break;
            }
            
            $result[$setting->setting_key] = $value;
        }
        
        return $result;
    }

    /**
     * Initialize default settings
     */
    public function initializeDefaultSettings()
    {
        $defaults = [
            // System Settings
            ['setting_key' => 'system_name', 'setting_value' => SYSTEM_NAME, 'setting_type' => 'text'],
            ['setting_key' => 'system_short_name', 'setting_value' => 'DEO SMVS', 'setting_type' => 'text'],
            ['setting_key' => 'system_logo', 'setting_value' => '', 'setting_type' => 'file'],
            ['setting_key' => 'system_favicon', 'setting_value' => '', 'setting_type' => 'file'],
            
            // District Settings
            ['setting_key' => 'district_name', 'setting_value' => 'Montserrado District', 'setting_type' => 'text'],
            ['setting_key' => 'district_office_address', 'setting_value' => 'Monrovia, Liberia', 'setting_type' => 'textarea'],
            ['setting_key' => 'district_phone', 'setting_value' => '+231-XXX-XXXX', 'setting_type' => 'text'],
            ['setting_key' => 'district_email', 'setting_value' => 'info@deo.gov.lr', 'setting_type' => 'text'],
            
            // Email Settings
            ['setting_key' => 'mail_protocol', 'setting_value' => 'smtp', 'setting_type' => 'text'],
            ['setting_key' => 'mail_host', 'setting_value' => 'smtp.gmail.com', 'setting_type' => 'text'],
            ['setting_key' => 'mail_port', 'setting_value' => '587', 'setting_type' => 'number'],
            ['setting_key' => 'mail_username', 'setting_value' => '', 'setting_type' => 'text'],
            ['setting_key' => 'mail_password', 'setting_value' => '', 'setting_type' => 'text'],
            ['setting_key' => 'mail_encryption', 'setting_value' => 'tls', 'setting_type' => 'text'],
            ['setting_key' => 'mail_from_email', 'setting_value' => 'noreply@deo.gov.lr', 'setting_type' => 'text'],
            ['setting_key' => 'mail_from_name', 'setting_value' => 'DEO System', 'setting_type' => 'text'],
            
            // Upload Settings
            ['setting_key' => 'max_logo_size', 'setting_value' => '2097152', 'setting_type' => 'number'],
            ['setting_key' => 'max_photo_size', 'setting_value' => '5242880', 'setting_type' => 'number'],
            ['setting_key' => 'allowed_image_types', 'setting_value' => 'jpg,jpeg,png', 'setting_type' => 'text'],
            ['setting_key' => 'thumbnail_width', 'setting_value' => '150', 'setting_type' => 'number'],
            ['setting_key' => 'thumbnail_height', 'setting_value' => '150', 'setting_type' => 'number'],
            
            // Feature Toggles
            ['setting_key' => 'maintenance_mode', 'setting_value' => '0', 'setting_type' => 'boolean'],
            ['setting_key' => 'public_verification_enabled', 'setting_value' => '1', 'setting_type' => 'boolean'],
            ['setting_key' => 'school_registration_enabled', 'setting_value' => '1', 'setting_type' => 'boolean'],
            ['setting_key' => 'csv_import_enabled', 'setting_value' => '1', 'setting_type' => 'boolean'],
            
            // Security Settings
            ['setting_key' => 'login_attempts', 'setting_value' => '5', 'setting_type' => 'number'],
            ['setting_key' => 'lockout_time', 'setting_value' => '15', 'setting_type' => 'number'],
            ['setting_key' => 'session_timeout', 'setting_value' => '3600', 'setting_type' => 'number'],
            
            // Pagination
            ['setting_key' => 'per_page', 'setting_value' => '15', 'setting_type' => 'number'],
            
            // Footer Settings
            ['setting_key' => 'footer_copyright', 'setting_value' => 'District Education Office - Liberia', 'setting_type' => 'text'],
            ['setting_key' => 'footer_credit', 'setting_value' => 'DEO School Management System', 'setting_type' => 'text'],
        ];
        
        foreach ($defaults as $default) {
            $existing = $this->where('setting_key', $default['setting_key'])->first();
            if (!$existing) {
                $this->insert($default);
            }
        }
    }
}