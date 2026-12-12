<?php
// Bagian atas semua halaman admin. Halaman harus sudah memanggil require_login('admin')
// dan mengisi $judul serta $aktif sebelum include file ini.
$menu = [
    'beranda'  => ['Dashboard', 'admin.php'],
    'akun'     => ['Kelola Akun', 'kelolaakun.php'],
    'kegiatan' => ['Program Kegiatan', 'kegiatan.php'],
    'saran'    => ['Saran & Kritik', 'sarankritikadmin.php'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> | Admin Masjid Al Syakur</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

<header class="topbar">
    <div class="wrap bar">
        <a class="brand" href="admin.php">Admin Masjid Al Syakur</a>

        <button type="button" class="menu-btn" aria-expanded="false" aria-controls="menu">Menu</button>

        <nav id="menu" class="menu" aria-label="Menu admin">
            <?php foreach ($menu as $kunci => $item): ?>
                <a href="<?= e($item[1]) ?>"<?= $kunci === $aktif ? ' aria-current="page"' : '' ?>><?= e($item[0]) ?></a>
            <?php endforeach; ?>
            <a class="lihat" href="<?= e(BASE_URL) ?>/user/navbar/landing_page.php">Lihat situs</a>
            <a class="keluar" href="<?= e(BASE_URL) ?>/login/logout.php">Keluar</a>
        </nav>
    </div>
</header>

<main class="wrap isi-admin">
