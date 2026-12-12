<?php
require_once __DIR__ . '/../login/auth.php';
require_login('admin');

$judul = 'Dashboard';
$aktif = 'beranda';

// Hitung isi sebuah tabel. Kalau tabelnya belum ada, hasilnya null (ditampilkan "-")
function hitung($conn, $tabel)
{
    try {
        $r = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM $tabel");
        return (int) mysqli_fetch_assoc($r)['jml'];
    } catch (mysqli_sql_exception $ex) {
        return null;
    }
}

$jml_akun     = hitung($conn, 'user_form');
$jml_kegiatan = hitung($conn, 'kegiatan');
$jml_saran    = hitung($conn, 'kritik_saran');

include '_atas.php';
?>

<div class="judul-halaman">
    <div>
        <h1>Halaman Admin</h1>
        <p>Selamat datang, <?= e($_SESSION['usermail']) ?>.</p>
    </div>
</div>

<?php tampil_flash(); ?>

<div class="kartu-grid">
    <a class="kartu" href="kelolaakun.php">
        <span class="angka"><?= $jml_akun === null ? '-' : $jml_akun ?></span>
        <strong>Kelola Akun</strong>
        <span>Lihat, ubah, dan hapus akun pengguna.</span>
    </a>
    <a class="kartu" href="kegiatan.php">
        <span class="angka"><?= $jml_kegiatan === null ? '-' : $jml_kegiatan ?></span>
        <strong>Program Kegiatan</strong>
        <span>Atur program yang tampil di halaman Program.</span>
    </a>
    <a class="kartu" href="sarankritikadmin.php">
        <span class="angka"><?= $jml_saran === null ? '-' : $jml_saran ?></span>
        <strong>Saran &amp; Kritik</strong>
        <span>Baca masukan yang dikirim jamaah.</span>
    </a>
</div>

<?php include '_bawah.php'; ?>
