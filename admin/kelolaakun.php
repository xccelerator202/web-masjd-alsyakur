<?php
require_once __DIR__ . '/../login/auth.php';
require_login('admin');

$judul = 'Kelola Akun';
$aktif = 'akun';

$hasil = mysqli_query($conn, 'SELECT id, email, level FROM user_form ORDER BY id');
$akun  = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

include '_atas.php';
?>

<div class="judul-halaman">
    <div>
        <h1>Kelola Akun</h1>
        <p><?= count($akun) ?> akun terdaftar.</p>
    </div>
</div>

<?php tampil_flash(); ?>

<div class="tabel-wrap">
    <table class="tabel">
        <thead>
            <tr>
                <th>ID</th>
                <th>E-mail</th>
                <th>Level</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($akun as $a): ?>
                <?php $saya = ((int) $a['id'] === (int) ($_SESSION['user_id'] ?? 0)); ?>
                <tr>
                    <td><?= (int) $a['id'] ?></td>
                    <td><?= e($a['email']) ?><?= $saya ? ' <span class="catatan">(akun Anda)</span>' : '' ?></td>
                    <td><span class="lencana <?= $a['level'] === 'admin' ? 'admin' : '' ?>"><?= e($a['level']) ?></span></td>
                    <td class="aksi-sel">
                        <a class="btn btn-garis btn-kecil" href="edit.php?id=<?= (int) $a['id'] ?>">Edit</a>
                        <?php if (!$saya): ?>
                            <form method="post" action="delete.php" onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                                <button type="submit" class="btn btn-bahaya btn-kecil">Hapus</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<p class="kembali"><a class="btn btn-garis" href="admin.php">Kembali ke Dashboard</a></p>

<?php include '_bawah.php'; ?>
