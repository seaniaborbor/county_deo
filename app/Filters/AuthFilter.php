<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = service('session');
        
        // Check if user is logged in
        if (!$session->has('user_id')) {
            $session->setFlashdata('error', 'Please login to access this page.');
            return redirect()->to('/login');
        }
        
        // Check if user account is active
        $userModel = model('App\Models\UserModel');
        $user = $userModel->find($session->get('user_id'));
        
        if (!$user || !$user->is_active) {
            $session->destroy();
            $session->setFlashdata('error', 'Your account has been deactivated. Please contact administrator.');
            return redirect()->to('/login');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nothing to do after
    }
}