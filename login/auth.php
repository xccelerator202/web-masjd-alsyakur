<?php
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Aman nampilin teks dari database/form ke halaman (cegah script nyasar)
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Tujuan setelah login, tergantung level akun
function halaman_tujuan($level)
{
    return $level === 'admin'
        ? BASE_URL . '/admin/admin.php'
        : BASE_URL . '/user/navbar/landing_page.php';
}

// Taruh di paling atas halaman yang wajib login.
// Contoh: require_login();          -> semua akun yang sudah login
//         require_login('admin');   -> khusus admin
function require_login($level = null)
{
    if (empty($_SESSION['usermail'])) {
        header('Location: ' . BASE_URL . '/login/login_form.php');
        exit;
    }
    if ($level !== null && ($_SESSION['level'] ?? '') !== $level) {
        header('Location: ' . halaman_tujuan($_SESSION['level'] ?? 'user'));
        exit;
    }
}

// ---------- Keamanan formulir (dipakai halaman admin) ----------

// Kode rahasia per sesi, ditempel di setiap form yang mengubah data
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

// Panggil di awal proses POST. Kalau kodenya ga cocok, proses dihentikan.
function csrf_cek()
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

// ---------- Pesan sementara (muncul sekali setelah redirect) ----------
function set_flash($teks, $jenis = 'info')
{
    $_SESSION['flash'] = [$jenis, $teks];
}

function tampil_flash()
{
    if (!empty($_SESSION['flash'])) {
        list($jenis, $teks) = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert ' . e($jenis) . '" role="status">' . e($teks) . '</div>';
    }
}
