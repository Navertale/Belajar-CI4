<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<h1 class='mb-4'><i class='bi bi-images'></i> Galeri</h1>

<!-- Filter Kategori -->
<div class='mb-4'>
    <a href='<?= base_url('galeri') ?>' class='btn btn-sm <?= !$kategori_aktif ? 'btn-primary' : 'btn-outline-primary' ?>'>Semua</a>
    <a href='<?= base_url('galeri?kategori=alam') ?>' class='btn btn-sm <?= $kategori_aktif === 'alam' ? 'btn-primary' : 'btn-outline-primary' ?>'>Alam</a>
    <a href='<?= base_url('galeri?kategori=gedung') ?>' class='btn btn-sm <?= $kategori_aktif === 'gedung' ? 'btn-primary' : 'btn-outline-primary' ?>'>Gedung</a>
</div>

<!-- Grid Gambar -->
<div class='row g-3'>
    <?php foreach ($gambar as $g): ?>
    <div class='col-md-4'>
        <div class='card h-100'>
            <img src='<?= esc($g['url_gambar']) ?>' class='card-img-top' alt='<?= esc($g['judul']) ?>'>
            <div class='card-body'>
                <h5 class='card-title'><?= esc($g['judul']) ?></h5>
                <p class='card-text text-muted'><?= esc(truncate_text($g['deskripsi'], 80)) ?></p>
                <span class='badge bg-info'><?= esc($g['kategori']) ?></span>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>