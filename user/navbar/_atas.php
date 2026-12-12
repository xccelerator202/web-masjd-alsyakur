<?php
// Bagian atas halaman user: <head> dan menu. Dipakai semua halaman di folder navbar.
// Sebelum include file ini, halaman harus mengisi $judul dan $aktif.
$alamat = 'Jl. Yanatera 4, RT.005/RW.001, Jatimelati, Kec. Pd. Melati, Kota Bks, Jawa Barat 17415';

$menu = [
    'beranda'      => ['Beranda', 'landing_page.php'],
    'program'      => ['Program', 'program.php'],
    'kepengurusan' => ['Kepengurusan', 'kepengurusan.php'],
    'saran'        => ['Saran & Kritik', 'sarankritikuser.php'],
    'tentang'      => ['Tentang', 'tentang.php'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> | Masjid Al Syakur</title>
    <link rel="stylesheet" href="../css/user.css">
</head>
<body>

<header class="topbar">
    <div class="wrap bar">
        <a class="brand" href="landing_page.php">Masjid Al Syakur</a>

        <button type="button" class="menu-btn" aria-expanded="false" aria-controls="menu">Menu</button>

        <nav id="menu" class="menu" aria-label="Menu utama">
            <?php foreach ($menu as $kunci => $item): ?>
                <a href="<?= e($item[1]) ?>"<?= $kunci === $aktif ? ' aria-current="page"' : '' ?>><?= e($item[0]) ?></a>
            <?php endforeach; ?>
            <a class="keluar" href="<?= e(BASE_URL) ?>/login/logout.php">Keluar</a>
        </nav>
    </div>
</header>
