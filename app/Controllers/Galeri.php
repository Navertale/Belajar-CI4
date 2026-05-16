<?php
namespace App\Controllers;

class Galeri extends BaseController
{
    public function index(): string
    {
        $kategori = $this->request->getGet('kategori');
        
        $semua_gambar = [
            ['judul' => 'Pantai Losari', 'url_gambar' => 'https://picsum.photos/seed/1/400/300', 'deskripsi' => 'Pantai Losari adalah salah satu pantai terindah di Makassar yang sangat terkenal.', 'kategori' => 'alam'],
            ['judul' => 'Hutan Pinus', 'url_gambar' => 'https://picsum.photos/seed/2/400/300', 'deskripsi' => 'Hutan pinus yang rindang dan sejuk di pegunungan Jawa Barat.', 'kategori' => 'alam'],
            ['judul' => 'Gedung Kampus', 'url_gambar' => 'https://picsum.photos/seed/3/400/300', 'deskripsi' => 'Gedung utama kampus yang megah dan modern dengan fasilitas lengkap.', 'kategori' => 'gedung'],
            ['judul' => 'Perpustakaan', 'url_gambar' => 'https://picsum.photos/seed/4/400/300', 'deskripsi' => 'Perpustakaan kampus yang nyaman dengan koleksi buku yang lengkap.', 'kategori' => 'gedung'],
            ['judul' => 'Danau Toba', 'url_gambar' => 'https://picsum.photos/seed/5/400/300', 'deskripsi' => 'Danau Toba adalah danau vulkanik terbesar di dunia yang ada di Sumatera Utara.', 'kategori' => 'alam'],
            ['judul' => 'Aula Kampus', 'url_gambar' => 'https://picsum.photos/seed/6/400/300', 'deskripsi' => 'Aula kampus yang luas dan modern untuk berbagai kegiatan mahasiswa.', 'kategori' => 'gedung'],
        ];

        // Filter berdasarkan kategori
        if ($kategori) {
            $gambar = array_filter($semua_gambar, fn($g) => $g['kategori'] === $kategori);
        } else {
            $gambar = $semua_gambar;
        }

        $data = [
            'title'            => 'Galeri',
            'gambar'           => $gambar,
            'kategori_aktif'   => $kategori,
        ];
        return view('galeri/index', $data);
    }
}