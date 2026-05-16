<?php
namespace App\Controllers;

class Demo extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'    => 'Halaman Demo',
            'tahun'    => date('Y'),
            'warna'    => ['merah', 'hijau', 'biru'],
            'user'     => ['nama' => 'Budi', 'email' => 'budi@mail.com'],
            'produk'   => [
                ['id' => 1, 'nama' => 'Laptop',   'harga' => 8500000],
                ['id' => 2, 'nama' => 'Mouse',    'harga' => 150000],
                ['id' => 3, 'nama' => 'Keyboard', 'harga' => 350000],
            ],
            'show_footer' => true,
            'promo'       => null,
        ];
        return view('demo/index', $data);
    }
}