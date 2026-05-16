<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class='row'>
    <div class='col-md-8'>
        <div class='card'>
            <div class='card-header bg-primary text-white'>
                <h4 class='mb-0'><i class='bi bi-person-circle'></i> Profil Mahasiswa</h4>
            </div>
            <div class='card-body'>
                <table class='table table-borderless'>
                    <tr><th width='200'>NPM</th><td><?= esc($npm) ?></td></tr>
                    <tr><th>Nama Lengkap</th><td><?= esc($nama) ?></td></tr>
                    <tr><th>Program Studi</th><td><?= esc($prodi) ?></td></tr>
                    <tr><th>Angkatan</th><td><?= esc($angkatan) ?></td></tr>
                    <tr>
                        <th>IPK</th>
                        <td>
                            <?php if ($ipk >= 3.5): ?>
                                <span class='badge bg-success fs-6'><?= $ipk ?></span>
                            <?php elseif ($ipk >= 3.0): ?>
                                <span class='badge bg-warning fs-6'><?= $ipk ?></span>
                            <?php else: ?>
                                <span class='badge bg-danger fs-6'><?= $ipk ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>

                <div class='text-center mt-3'>
                  <img src='<?= avatar_url($nama) ?>' class='rounded-circle mb-2' alt='Avatar'>
                  <p>Inisial: <strong><?= inisial_nama($nama) ?></strong></p>
                </div>

            </div>
        </div>
    </div>
    <div class='col-md-4'>
        <div class='card'>
            <div class='card-header bg-success text-white'>
                <h5 class='mb-0'><i class='bi bi-journal-bookmark'></i> Mata Kuliah</h5>
            </div>
            <ul class='list-group list-group-flush'>
                <?php foreach ($matkul as $mk): ?>
                <li class='list-group-item'>
                    <i class='bi bi-check2-circle text-success me-2'></i>
                    <?= esc($mk) ?>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>

<?= $this->endSection() ?>