<?php
require_once __DIR__ . '/../login/auth.php';
require_login('admin');

// Hapus satu kegiatan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $id = (int) ($_POST['id'] ?? 0);

    $stmt = mysqli_prepare($conn, 'DELETE FROM kegiatan WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);

    set_flash('Kegiatan berhasil dihapus.', 'info');
    header('Location: kegiatan.php');
    exit;
}

$judul = 'Program Kegiatan';
$aktif = 'kegiatan';

$hasil    = mysqli_query($conn, 'SELECT id, judul, deskripsi, gambar FROM kegiatan ORDER BY id');
$kegiatan = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

include '_atas.php';
?>

<div class="judul-halaman">
    <div>
        <h1>Program Kegiatan</h1>
        <p>Kegiatan di sini tampil di halaman Program yang dilihat jamaah.</p>
    </div>
    <a class="btn" href="kegiatan_form.php">Tambah kegiatan</a>
</div>

<?php tampil_flash(); ?>

<?php if (!$kegiatan): ?>
    <p class="kosong">Belum ada kegiatan. Klik "Tambah kegiatan" untuk membuat yang pertama.</p>
<?php else: ?>
    <div class="tabel-wrap">
        <table class="tabel">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kegiatan as $k): ?>
                    <tr>
                        <td>
                            <?php if ($k['gambar']): ?>
                                <img class="mini" src="../user/img/<?= e(rawurlencode($k['gambar'])) ?>" alt="">
                            <?php else: ?>
                                <span class="catatan">Tanpa gambar</span>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= e($k['judul']) ?></strong></td>
                        <td class="pesan-sel"><?= e(mb_strimwidth($k['deskripsi'], 0, 140, '...')) ?></td>
                        <td class="aksi-sel">
                            <a class="btn btn-garis btn-kecil" href="kegiatan_form.php?id=<?= (int) $k['id'] ?>">Edit</a>
                            <form method="post" action="" onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $k['id'] ?>">
                                <button type="submit" class="btn btn-bahaya btn-kecil">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<p class="kembali"><a class="btn btn-garis" href="admin.php">Kembali ke Dashboard</a></p>

<?php include '_bawah.php'; ?>
