<?php
namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\KategoriModel;

class Buku extends BaseController
{
    private BukuModel $bukuModel;
    private KategoriModel $kategoriModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index(): string
    {
        $keyword = $this->request->getGet('q') ?? '';
        $perPage = 10;
        $buku    = $this->bukuModel->getBukuPaginate($perPage, $keyword);
        $pager   = $this->bukuModel->pager;
        $data    = [
            'title'   => 'Daftar Buku',
            'buku'    => $buku,
            'pager'   => $pager,
            'keyword' => $keyword,
            'total'   => $this->bukuModel->countAllResults(false),
        ];
        return view('buku/index', $data);
    }

    public function detail(int $id): string
    {
        $buku = $this->bukuModel
            ->select('buku.*, kategori.nama AS nama_kategori')
            ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
            ->find($id);

        if (!$buku) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Buku tidak ditemukan');
        }
        return view('buku/detail', ['title' => 'Detail Buku', 'buku' => $buku]);
    }

    public function tambah(): string
    {
        return view('buku/form', [
            'title'    => 'Tambah Buku',
            'buku'     => null,
            'kategori' => $this->kategoriModel->getDropdown(),
        ]);
    }

    public function simpan()
    {
        $data = $this->ambilDataForm();

        if ($this->bukuModel->isKodeTaken($data['kode_buku'])) {
            session()->setFlashdata('error', 'Kode buku sudah digunakan.');
            return redirect()->back()->withInput();
        }

        $this->bukuModel->insert($data);
        session()->setFlashdata('sukses', "Buku '{$data['judul']}' berhasil ditambahkan.");
        return redirect()->to('/buku');
    }

    public function edit(int $id): string
    {
        $buku = $this->bukuModel->find($id);
        if (!$buku) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Buku tidak ditemukan');
        }
        return view('buku/form', [
            'title'    => 'Edit Buku: ' . $buku['judul'],
            'buku'     => $buku,
            'kategori' => $this->kategoriModel->getDropdown(),
        ]);
    }

    public function update(int $id)
    {
        $data = $this->ambilDataForm();

        if ($this->bukuModel->isKodeTaken($data['kode_buku'], $id)) {
            session()->setFlashdata('error', 'Kode buku sudah digunakan buku lain.');
            return redirect()->back()->withInput();
        }

        $this->bukuModel->update($id, $data);
        session()->setFlashdata('sukses', "Buku '{$data['judul']}' berhasil diperbarui.");
        return redirect()->to('/buku');
    }

    public function hapus(int $id)
    {
        $buku = $this->bukuModel->find($id);
        if (!$buku) {
            session()->setFlashdata('error', 'Buku tidak ditemukan.');
            return redirect()->to('/buku');
        }
        $this->bukuModel->delete($id);
        session()->setFlashdata('sukses', "Buku '{$buku['judul']}' berhasil dihapus.");
        return redirect()->to('/buku');
    }

    public function ekspor()
    {
        $buku = $this->bukuModel->getBukuDenganKategori();
        $tanggal = date('Y-m-d');
        
        $output = "No,Kode,Judul,Penulis,Penerbit,Tahun,Stok,Kategori\n";
        foreach ($buku as $i => $b) {
            $output .= ($i+1) . ',' . $b['kode_buku'] . ',' . $b['judul'] . ',' . $b['penulis'] . ',' . $b['penerbit'] . ',' . $b['tahun'] . ',' . $b['stok'] . ',' . $b['nama_kategori'] . "\n";
        }

        return $this->response
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="buku-export-'.$tanggal.'.csv"')
            ->setBody($output);
    }

    private function ambilDataForm(): array
    {
        return [
            'kode_buku'   => strtoupper($this->request->getPost('kode_buku')),
            'judul'       => $this->request->getPost('judul'),
            'penulis'     => $this->request->getPost('penulis'),
            'penerbit'    => $this->request->getPost('penerbit'),
            'tahun'       => $this->request->getPost('tahun') ?: null,
            'isbn'        => $this->request->getPost('isbn'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'stok'        => (int) $this->request->getPost('stok'),
            'kategori_id' => $this->request->getPost('kategori_id') ?: null,
        ];
    }
}