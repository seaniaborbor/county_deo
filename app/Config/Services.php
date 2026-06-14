<?php

namespace Config;

use CodeIgniter\Config\BaseService;
use App\Services\AuthService;
use App\Services\AuditService;
use App\Models\SettingModel;
use CodeIgniter\Email\Email;
use Config\Email as EmailConfig;

class Services extends BaseService
{
    /**
     * Auth Service
     */
    public static function auth($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('auth');
        }
        
        return new AuthService();
    }
    
    /**
     * Audit Service
     */
    public static function audit($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('audit');
        }
        
        return new AuditService();
    }

    /**
     * Email service configured from database settings when available.
     */
    public static function email($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('email');
        }

        $config = new EmailConfig();

        // Load settings from DB if model/table exists
        try {
            $settingModel = new SettingModel();

            $protocol = $settingModel->getSetting('mail_protocol', $config->protocol);
            $config->protocol = $protocol;
            $config->SMTPHost = $settingModel->getSetting('mail_host', $config->SMTPHost);
            $config->SMTPPort = (int) $settingModel->getSetting('mail_port', $config->SMTPPort);
            $config->SMTPUser = $settingModel->getSetting('mail_username', $config->SMTPUser);
            $config->SMTPPass = $settingModel->getSetting('mail_password', $config->SMTPPass);
            $config->SMTPCrypto = $settingModel->getSetting('mail_encryption', $config->SMTPCrypto);
            $config->fromEmail = $settingModel->getSetting('mail_from_email', $config->fromEmail);
            $config->fromName = $settingModel->getSetting('mail_from_name', $config->fromName);
        } catch (\Throwable $e) {
            // If settings table is missing or model fails, fall back to config file values.
        }

        return new Email($config);
    }
}