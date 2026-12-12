<?php
require_once __DIR__ . '/../../login/auth.php';
require_login();

$judul = 'Program';
$aktif = 'program';

// Daftar program diambil dari database. Admin mengaturnya lewat menu "Program Kegiatan".
$hasil   = mysqli_query($conn, 'SELECT judul, gambar, deskripsi FROM kegiatan ORDER BY id');
$program = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

include '_atas.php';
?>

<section class="page-hero">
    <div class="wrap">
        <h1>Program</h1>
        <p>Kegiatan yang berjalan di Masjid Al Syakur.</p>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <?php if (!$program): ?>
            <p class="info-kosong">Belum ada program yang ditampilkan.</p>
        <?php endif; ?>

        <?php foreach ($program as $p): ?>
            <article class="program<?= $p['gambar'] ? '' : ' tanpa-gambar' ?>">
                <?php if ($p['gambar']): ?>
                    <img src="../img/<?= e(rawurlencode($p['gambar'])) ?>" alt="<?= e($p['judul']) ?>" loading="lazy">
                <?php endif; ?>
                <div>
                    <h2><?= e($p['judul']) ?></h2>
                    <p><?= e($p['deskripsi']) ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php include '_bawah.php'; ?>
