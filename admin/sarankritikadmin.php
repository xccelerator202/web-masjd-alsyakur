<?php
require_once __DIR__ . '/../login/auth.php';
require_login('admin');

// Hapus satu pesan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $id = (int) ($_POST['id'] ?? 0);

    $stmt = mysqli_prepare($conn, 'DELETE FROM kritik_saran WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);

    set_flash('Pesan berhasil dihapus.', 'info');
    header('Location: sarankritikadmin.php');
    exit;
}

$judul = 'Saran & Kritik';
$aktif = 'saran';

$hasil = mysqli_query($conn, 'SELECT id, nama, kritik_saran FROM kritik_saran ORDER BY id DESC');
$pesan = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

include '_atas.php';
?>

<div class="judul-halaman">
    <div>
        <h1>Saran &amp; Kritik</h1>
        <p><?= count($pesan) ?> pesan masuk, yang terbaru di atas.</p>
    </div>
</div>

<?php tampil_flash(); ?>

<?php if (!$pesan): ?>
    <p class="kosong">Belum ada saran atau kritik yang masuk.</p>
<?php else: ?>
    <div class="tabel-wrap">
        <table class="tabel">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Pesan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pesan as $p): ?>
                    <tr>
                        <td><?= (int) $p['id'] ?></td>
                        <td><?= e($p['nama']) ?></td>
                        <td class="pesan-sel"><?= nl2br(e($p['kritik_saran'])) ?></td>
                        <td class="aksi-sel">
                            <form method="post" action="" onsubmit="return confirm('Yakin ingin menghapus pesan ini?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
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
