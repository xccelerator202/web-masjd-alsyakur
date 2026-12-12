<?php
require_once __DIR__ . '/../login/auth.php';
require_login('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kelolaakun.php');
    exit;
}
csrf_cek();

$id = (int) ($_POST['id'] ?? 0);

if ($id === (int) ($_SESSION['user_id'] ?? 0)) {
    set_flash('Akun yang sedang Anda pakai tidak bisa dihapus.', 'error');
} else {
    $stmt = mysqli_prepare($conn, 'DELETE FROM user_form WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    set_flash('Akun berhasil dihapus.', 'info');
}

header('Location: kelolaakun.php');
exit;
