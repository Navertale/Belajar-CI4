<?php
namespace App\Controllers;

class Profil extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'    => 'Profil Mahasiswa',
            'npm'      => '2310010190',
            'nama'     => 'Nama Kamu',
            'prodi'    => 'Teknik Informatika',
            'angkatan' => '2023',
            'ipk'      => 3.75,
            'matkul'   => [
                'Pemrograman Web 2',
                'Basis Data',
                'Algoritma',
                'Jaringan Komputer',
                'Sistem Operasi',
            ],
        ];
        return view('profil/index', $data);
    }
}