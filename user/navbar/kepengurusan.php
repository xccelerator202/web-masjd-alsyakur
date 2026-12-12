<?php
require_once __DIR__ . '/../../login/auth.php';
require_login();

$judul = 'Kepengurusan';
$aktif = 'kepengurusan';

// Mau ganti nama/foto/tugas? Cukup edit daftar ini.
// Format: [nama, jabatan, foto, [tugas, tugas, ...]]
$ketua = ['Muhammad Abdullah', 'Ketua DKM', 'pp2.jpg', [
    'Memimpin dan mengkoordinasikan seluruh kegiatan DKM',
    'Menyusun rencana strategis untuk pengembangan masjid',
    'Mengoordinasikan hubungan dengan pihak eksternal',
    'Mengambil keputusan penting terkait kegiatan dan pembiayaan masjid',
]];

$pengurus = [
    ['Siti Nur', 'Wakil Ketua DKM', 'pp5.jpg', [
        'Mendampingi Ketua DKM dalam mengkoordinasikan kegiatan DKM',
        'Menggantikan Ketua DKM jika diperlukan',
        'Membantu pengambilan keputusan strategis',
        'Mengoordinasikan komunikasi antara DKM dengan pengurus masjid',
    ]],
    ['Ahmad Hasan', 'Sekretaris DKM', 'pp4.jpg', [
        'Menangani administrasi dan dokumentasi DKM',
        'Menyusun agenda rapat dan mencatat hasil rapat',
        'Mengelola komunikasi internal dan eksternal DKM',
        'Mengatur jadwal rapat dan kegiatan DKM',
    ]],
    ['Siti Rahmawati', 'Bendahara DKM', 'pp5.jpg', [
        'Mengelola keuangan DKM',
        'Mencatat pemasukan dan pengeluaran DKM',
        'Menyusun laporan keuangan DKM',
        'Mengelola dana infaq, sedekah, dan sumbangan untuk keperluan masjid',
    ]],
    ['Ali Hadi', 'Anggota DKM', 'pp2.jpg', [
        'Mengawasi dan mengelola program kesejahteraan sosial masjid, termasuk bantuan masyarakat, pengumpulan donasi, dan kegiatan sosial lainnya',
    ]],
    ['Aisyah Nur', 'Anggota DKM', 'pp6.jpg', [
        'Mengkoordinasikan program pendidikan dan pengajaran agama, seperti kelas Al-Quran, kajian keislaman, dan kegiatan pendidikan anak-anak',
    ]],
    ['Ahmad Fauzi', 'Anggota DKM', 'pp4.jpg', [
        'Bertanggung jawab atas pembangunan dan perawatan fisik masjid, termasuk proyek perbaikan, kebersihan, keamanan, dan fasilitas masjid',
    ]],
    ['Fatimah Azizah', 'Anggota DKM', 'pp5.jpg', [
        'Menyelenggarakan program dakwah dan tabligh, seperti ceramah, pengajian, dan penyebaran pesan-pesan agama',
    ]],
    ['Hasan Basri', 'Anggota DKM', 'pp2.jpg', [
        'Mengelola keuangan masjid, mencatat pemasukan dan pengeluaran, menyusun laporan keuangan, serta mengawasi dana infaq, sedekah, dan sumbangan lainnya',
    ]],
];

// Dipakai berulang, jadi dibikin fungsi kecil
function kartu_pengurus($p, $kelas = '')
{
    ?>
    <article class="pengurus-kartu <?= e($kelas) ?>">
        <img src="../img/<?= e($p[2]) ?>" alt="Foto <?= e($p[0]) ?>" loading="lazy">
        <div>
            <h3><?= e($p[0]) ?></h3>
            <p class="jabatan"><?= e($p[1]) ?></p>
            <ul class="tugas">
                <?php foreach ($p[3] as $tugas): ?>
                    <li><?= e($tugas) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </article>
    <?php
}

include '_atas.php';
?>

<section class="page-hero">
    <div class="wrap">
        <h1>Kepengurusan</h1>
        <p>Dewan Kemakmuran Masjid (DKM) Al Syakur.</p>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <?php kartu_pengurus($ketua, 'ketua'); ?>

        <div class="pengurus-grid">
            <?php foreach ($pengurus as $p) { kartu_pengurus($p); } ?>
        </div>
    </div>
</section>

<?php include '_bawah.php'; ?>
