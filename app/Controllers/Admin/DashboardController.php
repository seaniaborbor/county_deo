<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Admin Dashboard',
            'page_title' => 'DEO Super Administrator Dashboard'
        ];
        
        return view('admin/dashboard', $data);
    }
}