<?php
namespace App\Controllers;

class LoopTable extends BaseController
{
    public function index()
    {
        $data['title'] = 'Tabel dengan Looping';
        
        // Generate data dengan looping
        $data['multiplication'] = [];
        for ($i = 1; $i <= 10; $i++) {
            for ($j = 1; $j <= 10; $j++) {
                $data['multiplication'][$i][$j] = $i * $j;
            }
        }
        
        // Data fibonacci
        $data['fibonacci'] = $this->generateFibonacci(15);
        
        return view('loop_table', $data);
    }
    
    private function generateFibonacci($n)
    {
        $fib = [0, 1];
        for ($i = 2; $i < $n; $i++) {
            $fib[$i] = $fib[$i-1] + $fib[$i-2];
        }
        return $fib;
    }
}