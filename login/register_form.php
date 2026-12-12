<?php
require_once 'auth.php';

if (!empty($_SESSION['usermail'])) {
    header('Location: ' . halaman_tujuan($_SESSION['level'] ?? 'user'));
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['usermail'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $cpass = $_POST['cpassword'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format e-mail belum benar. Contoh: nama@email.com';
    } elseif (strlen($pass) < 6) {
        $error = 'Kata sandi minimal 6 karakter.';
    } elseif ($pass !== $cpass) {
        $error = 'Konfirmasi kata sandi belum sama. Ketik ulang keduanya.';
    } else {
        // Cek apakah e-mail sudah dipakai
        $cek = mysqli_prepare($conn, 'SELECT id FROM user_form WHERE email = ? LIMIT 1');
        mysqli_stmt_bind_param($cek, 's', $email);
        mysqli_stmt_execute($cek);

        if (mysqli_fetch_assoc(mysqli_stmt_get_result($cek))) {
            $error = 'E-mail ini sudah terdaftar. Silakan masuk, atau pakai e-mail lain.';
        } else {
            $hash  = password_hash($pass, PASSWORD_DEFAULT);
            $level = 'user';
            $ins = mysqli_prepare($conn, 'INSERT INTO user_form (email, password, level) VALUES (?, ?, ?)');
            mysqli_stmt_bind_param($ins, 'sss', $email, $hash, $level);
            mysqli_stmt_execute($ins);

            header('Location: login_form.php?registered=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | Masjid Al Syakur</title>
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
            <h1>Buat akun</h1>
            <p class="lead">Cukup e-mail dan kata sandi.</p>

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
                           placeholder="Minimal 6 karakter" autocomplete="new-password" required>
                    <button type="button" class="toggle-pass" aria-controls="password" aria-pressed="false">Lihat</button>
                </div>
            </div>

            <div class="field">
                <label for="cpassword">Ulangi kata sandi</label>
                <input type="password" id="cpassword" name="cpassword"
                       placeholder="Ketik ulang kata sandi" autocomplete="new-password" required>
            </div>

            <button type="submit" class="btn">Daftar</button>

            <p class="switch">Sudah punya akun? <a href="login_form.php">Masuk sekarang</a></p>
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
