<?php
namespace App\Controllers;

class TableController extends BaseController
{
    public function index()
    {
        // Data untuk tabel
        $data['title'] = 'Data Produk';
        $data['products'] = [
            ['id' => 1, 'name' => 'Laptop ASUS', 'price' => 7500000, 'stock' => 15],
            ['id' => 2, 'name' => 'Mouse Logitech', 'price' => 250000, 'stock' => 50],
            ['id' => 3, 'name' => 'Keyboard Mechanical', 'price' => 850000, 'stock' => 25],
            ['id' => 4, 'name' => 'Monitor LG 24"', 'price' => 2500000, 'stock' => 10],
            ['id' => 5, 'name' => 'Webcam HD', 'price' => 450000, 'stock' => 30]
        ];
        
        return view('table_view', $data);
    }
}