<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;

class HomeController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Welcome',
            'page_title' => 'District Education Office - Liberia'
        ];
        
        return view('public/home', $data);
    }
    
    public function about()
    {
        $data = [
            'title' => 'About Us'
        ];
        
        return view('public/about', $data);
    }
    
    public function contact()
    {
        $data = [
            'title' => 'Contact Us'
        ];
        
        return view('public/contact', $data);
    }
    
    public function terms()
    {
        $data = [
            'title' => 'Terms of Use'
        ];
        
        return view('public/terms', $data);
    }
    
    public function privacy()
    {
        $data = [
            'title' => 'Privacy Policy'
        ];
        
        return view('public/privacy', $data);
    }
}