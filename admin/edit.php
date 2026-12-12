<?php
require_once __DIR__ . '/../login/auth.php';
require_login('admin');

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($conn, 'SELECT id, email, level FROM user_form WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$akun = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$akun) {
    set_flash('Akun tidak ditemukan.', 'error');
    header('Location: kelolaakun.php');
    exit;
}

$saya  = ($id === (int) ($_SESSION['user_id'] ?? 0));
$error = '';
$email = $akun['email'];
$level = $akun['level'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();

    $email = trim($_POST['email'] ?? '');
    $level = $saya ? $akun['level'] : ($_POST['level'] ?? 'user');   // akun sendiri: level dikunci
    $baru  = $_POST['password_baru'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format e-mail belum benar.';
    } elseif (!in_array($level, ['user', 'admin'], true)) {
        $error = 'Level harus user atau admin.';
    } elseif ($baru !== '' && strlen($baru) < 6) {
        $error = 'Kata sandi baru minimal 6 karakter.';
    } else {
        // E-mail ga boleh sama dengan akun lain
        $cek = mysqli_prepare($conn, 'SELECT id FROM user_form WHERE email = ? AND id <> ? LIMIT 1');
        mysqli_stmt_bind_param($cek, 'si', $email, $id);
        mysqli_stmt_execute($cek);

        if (mysqli_fetch_assoc(mysqli_stmt_get_result($cek))) {
            $error = 'E-mail itu sudah dipakai akun lain.';
        } else {
            if ($baru !== '') {
                $hash = password_hash($baru, PASSWORD_DEFAULT);
                $upd = mysqli_prepare($conn, 'UPDATE user_form SET email = ?, level = ?, password = ? WHERE id = ?');
                mysqli_stmt_bind_param($upd, 'sssi', $email, $level, $hash, $id);
            } else {
                $upd = mysqli_prepare($conn, 'UPDATE user_form SET email = ?, level = ? WHERE id = ?');
                mysqli_stmt_bind_param($upd, 'ssi', $email, $level, $id);
            }
            mysqli_stmt_execute($upd);

            if ($saya) {
                $_SESSION['usermail'] = $email;
            }
            set_flash('Akun berhasil diubah.', 'info');
            header('Location: kelolaakun.php');
            exit;
        }
    }
}

$judul = 'Edit Akun';
$aktif = 'akun';
include '_atas.php';
?>

<div class="judul-halaman">
    <div>
        <h1>Edit Akun</h1>
        <p>ID akun: <?= (int) $id ?></p>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert error" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<form class="form-admin" method="post" action="" novalidate>
    <?= csrf_field() ?>

    <div class="field">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
    </div>

    <div class="field">
        <label for="level">Level</label>
        <select id="level" name="level"<?= $saya ? ' disabled' : '' ?>>
            <option value="user"<?= $level === 'user' ? ' selected' : '' ?>>user</option>
            <option value="admin"<?= $level === 'admin' ? ' selected' : '' ?>>admin</option>
        </select>
        <?php if ($saya): ?>
            <p class="bantuan">Level akun Anda sendiri tidak bisa diubah, supaya Anda tidak terkunci dari halaman admin.</p>
        <?php endif; ?>
    </div>

    <div class="field">
        <label for="password_baru">Kata sandi baru</label>
        <input type="password" id="password_baru" name="password_baru" autocomplete="new-password"
               placeholder="Kosongkan jika tidak ingin mengganti">
        <p class="bantuan">Kata sandi disimpan dalam bentuk terenkripsi, jadi yang lama tidak bisa ditampilkan.</p>
    </div>

    <div class="aksi-form">
        <button type="submit" class="btn">Simpan</button>
        <a class="btn btn-garis" href="kelolaakun.php">Batal</a>
    </div>
</form>

<?php include '_bawah.php'; ?>
