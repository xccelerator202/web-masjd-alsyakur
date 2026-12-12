<?php
require_once __DIR__ . '/../../login/auth.php';
require_login();

$judul = 'Saran & Kritik';
$aktif = 'saran';

$error = '';
$nama  = '';
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama'] ?? '');
    $pesan = trim($_POST['kritik_saran'] ?? '');

    if ($nama === '' || $pesan === '') {
        $error = 'Nama dan pesan wajib diisi.';
    } elseif (mb_strlen($nama) > 100) {
        $error = 'Nama maksimal 100 karakter.';
    } elseif (mb_strlen($pesan) > 2000) {
        $error = 'Pesan maksimal 2000 karakter. Ringkas sedikit lalu kirim lagi.';
    } else {
        $stmt = mysqli_prepare($conn, 'INSERT INTO kritik_saran (nama, kritik_saran) VALUES (?, ?)');
        mysqli_stmt_bind_param($stmt, 'ss', $nama, $pesan);
        mysqli_stmt_execute($stmt);

        // Redirect biar kalau halaman di-refresh, pesan ga terkirim dua kali
        header('Location: sarankritikuser.php?terkirim=1');
        exit;
    }
}

$terkirim = isset($_GET['terkirim']);
include '_atas.php';
?>

<section class="page-hero">
    <div class="wrap">
        <h1>Saran &amp; Kritik</h1>
        <p>Masukan Anda membantu kami memperbaiki masjid dan website ini.</p>
    </div>
</section>

<section class="section">
    <div class="wrap form-sempit">

        <?php if ($terkirim): ?>
            <div class="alert info" role="status">Pesan terkirim. Terima kasih atas saran dan kritik Anda.</div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form action="" method="post" novalidate>
            <div class="field">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="<?= e($nama) ?>"
                       placeholder="Nama Anda" maxlength="100" required>
            </div>

            <div class="field">
                <label for="kritik_saran">Saran &amp; kritik</label>
                <textarea id="kritik_saran" name="kritik_saran" rows="6" maxlength="2000"
                          placeholder="Tulis saran atau kritik Anda di sini" required><?= e($pesan) ?></textarea>
            </div>

            <button type="submit" class="btn">Kirim pesan</button>
        </form>
    </div>
</section>

<?php include '_bawah.php'; ?>
