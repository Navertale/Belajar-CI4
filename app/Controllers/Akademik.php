<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Akademik extends BaseController
{
    public function index(): string
    {
        return '<h1>Sistem Informasi Akademik</h1><p>Nama: Budi Santoso</p>';
    }

    public function matkul(): string
    {
        return '<h1>Mata Kuliah</h1>
        <ul>
         <li>Pemrograman Web 2</li>
         <li>Basis Data</li>
         <li>Algoritma</li>
         <li>Jaringan Komputer</li>
         <li>Sistem Operasi</li>
        </ul>';
    }

    public function nilai(int $nim = 0): string
    {
        return "<h1>Nilai Mahasiswa</h1><p>Nilai mahasiswa dengan NIM: {$nim}</p>";
    }

}

