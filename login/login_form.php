<?php
require_once 'auth.php';

// Kalau sudah login, langsung arahkan ke halamannya
if (!empty($_SESSION['usermail'])) {
    header('Location: ' . halaman_tujuan($_SESSION['level'] ?? 'user'));
    exit;
}

$error = '';
$info  = isset($_GET['registered']) ? 'Akun berhasil dibuat. Silakan masuk.' : '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['usermail'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, 'SELECT id, email, password, level FROM user_form WHERE email = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    $berhasil = false;
    if ($row) {
        if (password_verify($pass, $row['password'])) {
            $berhasil = true;
        } elseif (hash_equals($row['password'], $pass)) {
            // Akun lama (password masih polos): dianggap benar, lalu langsung diamankan
            $berhasil = true;
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $upd = mysqli_prepare($conn, 'UPDATE user_form SET password = ? WHERE id = ?');
            mysqli_stmt_bind_param($upd, 'si', $hash, $row['id']);
            mysqli_stmt_execute($upd);
        }
    }

    if ($berhasil) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = (int) $row['id'];
        $_SESSION['usermail'] = $row['email'];
        $_SESSION['level']    = $row['level'];
        header('Location: ' . halaman_tujuan($row['level']));
        exit;
    }
    $error = 'E-mail atau kata sandi salah. Periksa lagi lalu coba masuk kembali.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Masjid Al Syakur</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<main class="auth">

    <aside class="auth-aside">
        <div class="arch" role="img" aria-label="Foto Masjid Al Syakur"></div>
        <div class="aside-text">
            <h2>Masjid Al Syakur</h2>
            <p>Jl. Yanatera 4, RT.005/RW.001, Jatimelati, Kec. Pd. Melati, Kota Bks, Jawa Barat 17415</p>
        </div>
    </aside>

    <section class="auth-main">
        <form class="auth-card" action="" method="post" novalidate>
            <h1>Masuk</h1>
            <p class="lead">Gunakan e-mail yang sudah terdaftar.</p>

            <?php if ($info): ?>
                <div class="alert info" role="status"><?= e($info) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert error" role="alert"><?= e($error) ?></div>
            <?php endif; ?>

            <div class="field">
                <label for="usermail">E-mail</label>
                <input type="email" id="usermail" name="usermail" value="<?= e($email) ?>"
                       placeholder="nama@email.com" autocomplete="email" required autofocus>
            </div>

            <div class="field">
                <label for="password">Kata sandi</label>
                <div class="pass-wrap">
                    <input type="password" id="password" name="password"
                           placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                    <button type="button" class="toggle-pass" aria-controls="password" aria-pressed="false">Lihat</button>
                </div>
            </div>

            <button type="submit" class="btn">Masuk</button>

            <p class="switch">Belum punya akun? <a href="register_form.php">Daftar sekarang</a></p>
        </form>
    </section>

</main>

<script>
    document.querySelectorAll('.toggle-pass').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var input = document.getElementById(tombol.getAttribute('aria-controls'));
            var tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            tombol.textContent = tampil ? 'Sembunyikan' : 'Lihat';
            tombol.setAttribute('aria-pressed', tampil);
        });
    });
</script>
</body>
</html>
