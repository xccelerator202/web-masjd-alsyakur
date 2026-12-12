<?php
require_once __DIR__ . '/../../login/auth.php';
require_login();

$judul = 'Tentang';
$aktif = 'tentang';
include '_atas.php';
?>

<section class="page-hero">
    <div class="wrap">
        <h1>Tentang</h1>
        <p>Mengenal Masjid Al Syakur.</p>
    </div>
</section>

<section class="section">
    <div class="wrap tentang">
        <div class="isi">
            <p>Masjid Al Syakur adalah tempat ibadah di komplek perumahan Bulog 2. Masjid ini dibangun untuk memenuhi kebutuhan ibadah umat Muslim yang tinggal di komplek tersebut.</p>

            <p>Masjid menyediakan fasilitas untuk shalat lima waktu, shalat Jumat, dan kegiatan keagamaan lainnya. Di dalamnya terdapat musholla utama dengan fasilitas lengkap seperti mihrab, mimbar, dan tempat wudhu.</p>

            <p>Masjid ini menjadi pusat spiritualitas dan tempat jamaah berkumpul untuk beribadah serta mempererat persaudaraan. Desain arsitekturnya disesuaikan dengan kebutuhan dan budaya setempat, sehingga nyaman dan khusyuk bagi jamaah.</p>

            <p>Masjid Al Syakur juga menjadi pusat komunitas Muslim di lingkungan Komplek Bulog 2, tempat berbagai kegiatan sosial dan keagamaan diadakan, seperti pengajian, kajian Islam, dan dakwah. Perannya penting dalam memperkuat nilai-nilai keagamaan dan menjaga keharmonisan warga.</p>

            <p>Dengan demikian, masjid ini menjadi tempat penting bagi jamaah untuk beribadah, menimba ilmu agama, dan memperkuat ikatan keagamaan dalam kehidupan sehari-hari.</p>
        </div>

        <aside class="kotak-alamat">
            <h2>Alamat</h2>
            <p><?= e($alamat) ?></p>
        </aside>
    </div>
</section>

<?php include '_bawah.php'; ?>
