<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class NoAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = service('session');
        
        // If user is already logged in, redirect to appropriate dashboard
        if ($session->has('user_id')) {
            $role = $session->get('role');
            
            if ($role === 'super_admin') {
                return redirect()->to('/admin/dashboard');
            } elseif ($role === 'school_admin') {
                return redirect()->to('/school/dashboard');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nothing to do after
    }
}