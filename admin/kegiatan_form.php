<?php
require_once __DIR__ . '/../login/auth.php';
require_login('admin');

// Daftar gambar yang tersedia di folder user/img (admin tinggal memilih)
function daftar_gambar()
{
    $dir  = __DIR__ . '/../user/img/';
    $file = array_merge(glob($dir . '*.jpg'), glob($dir . '*.jpeg'), glob($dir . '*.png'));
    $nama = array_map('basename', $file);
    sort($nama, SORT_NATURAL | SORT_FLAG_CASE);
    return $nama;
}
$gambar_ada = daftar_gambar();

$id        = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$mengedit  = $id > 0;
$error     = '';
$judul_k   = '';
$deskripsi = '';
$gambar    = '';

if ($mengedit && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = mysqli_prepare($conn, 'SELECT judul, deskripsi, gambar FROM kegiatan WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$row) {
        set_flash('Kegiatan tidak ditemukan.', 'error');
        header('Location: kegiatan.php');
        exit;
    }
    $judul_k   = $row['judul'];
    $deskripsi = $row['deskripsi'];
    $gambar    = (string) $row['gambar'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();

    $judul_k   = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $gambar    = $_POST['gambar'] ?? '';

    if ($judul_k === '' || $deskripsi === '') {
        $error = 'Judul dan deskripsi wajib diisi.';
    } elseif (mb_strlen($judul_k) > 100) {
        $error = 'Judul maksimal 100 karakter.';
    } elseif (mb_strlen($deskripsi) > 1000) {
        $error = 'Deskripsi maksimal 1000 karakter.';
    } elseif ($gambar !== '' && !in_array($gambar, $gambar_ada, true)) {
        $error = 'Gambar yang dipilih tidak ditemukan.';
    } else {
        $gbr = $gambar === '' ? null : $gambar;

        if ($mengedit) {
            $stmt = mysqli_prepare($conn, 'UPDATE kegiatan SET judul = ?, deskripsi = ?, gambar = ? WHERE id = ?');
            mysqli_stmt_bind_param($stmt, 'sssi', $judul_k, $deskripsi, $gbr, $id);
        } else {
            $stmt = mysqli_prepare($conn, 'INSERT INTO kegiatan (judul, deskripsi, gambar) VALUES (?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'sss', $judul_k, $deskripsi, $gbr);
        }
        mysqli_stmt_execute($stmt);

        set_flash($mengedit ? 'Kegiatan berhasil diubah.' : 'Kegiatan berhasil ditambahkan.', 'info');
        header('Location: kegiatan.php');
        exit;
    }
}

$judul = $mengedit ? 'Edit Kegiatan' : 'Tambah Kegiatan';
$aktif = 'kegiatan';
include '_atas.php';
?>

<div class="judul-halaman">
    <div>
        <h1><?= e($judul) ?></h1>
        <p>Isi data kegiatan, lalu simpan.</p>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert error" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<form class="form-admin" method="post" action="" novalidate>
    <?= csrf_field() ?>
    <?php if ($mengedit): ?>
        <input type="hidden" name="id" value="<?= (int) $id ?>">
    <?php endif; ?>

    <div class="field">
        <label for="judul">Judul kegiatan</label>
        <input type="text" id="judul" name="judul" value="<?= e($judul_k) ?>" maxlength="100" required>
    </div>

    <div class="field">
        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="6" maxlength="1000" required><?= e($deskripsi) ?></textarea>
    </div>

    <div class="field">
        <label for="gambar">Gambar</label>
        <select id="gambar" name="gambar">
            <option value="">(tanpa gambar)</option>
            <?php foreach ($gambar_ada as $g): ?>
                <option value="<?= e($g) ?>"<?= $g === $gambar ? ' selected' : '' ?>><?= e($g) ?></option>
            <?php endforeach; ?>
        </select>
        <p class="bantuan">Pilihan diambil dari folder <code>user/img</code>. Untuk gambar baru, taruh dulu filenya di folder itu.</p>
    </div>

    <div class="aksi-form">
        <button type="submit" class="btn"><?= $mengedit ? 'Simpan perubahan' : 'Tambah kegiatan' ?></button>
        <a class="btn btn-garis" href="kegiatan.php">Batal</a>
    </div>
</form>

<?php include '_bawah.php'; ?>
