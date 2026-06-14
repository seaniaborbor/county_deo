<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = service('session');
        
        // Check if user is logged in
        if (!$session->has('user_id')) {
            $session->setFlashdata('error', 'Please login to access this page.');
            return redirect()->to('/login');
        }
        
        // Check if user has required role
        if ($arguments && !empty($arguments)) {
            $userRole = $session->get('role');
            
            if (!in_array($userRole, $arguments)) {
                $session->setFlashdata('error', 'You do not have permission to access this page.');
                
                // Redirect based on role
                if ($userRole === 'super_admin') {
                    return redirect()->to('/admin/dashboard');
                } elseif ($userRole === 'school_admin') {
                    return redirect()->to('/school/dashboard');
                } else {
                    return redirect()->to('/');
                }
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nothing to do after
    }
}