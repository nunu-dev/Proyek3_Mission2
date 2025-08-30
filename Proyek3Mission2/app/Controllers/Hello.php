<?php
namespace App\Controllers;

class Hello extends BaseController
{
    public function index()
    {
        return view('hello_world');
    }
    
    public function greet($name = 'World')
    {
        $data = [
            'title' => 'Greeting Page',
            'name' => $name,
            'message' => "Hello, $name! Welcome to CodeIgniter 4"
        ];
        
        return view('greeting', $data);
    }
}