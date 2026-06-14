<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class MaintenanceFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = service('session');
        $db = \Config\Database::connect();
        
        // Check if maintenance mode is enabled
        $query = $db->table('settings')
            ->select('setting_value')
            ->where('setting_key', 'maintenance_mode')
            ->get();
        
        $maintenance = $query->getRow();
        
        if ($maintenance && $maintenance->setting_value === '1') {
            // Allow super admin to access during maintenance
            if ($session->has('user_id') && $session->get('role') === 'super_admin') {
                return;
            }
            
            // Show maintenance page
            $response = service('response');
            $response->setBody(view('errors/maintenance'));
            $response->setStatusCode(503);
            return $response;
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nothing to do after
    }
}