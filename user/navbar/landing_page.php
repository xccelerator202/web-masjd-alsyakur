<?php
require_once __DIR__ . '/../../login/auth.php';
require_login();

$judul = 'Beranda';
$aktif = 'beranda';
include '_atas.php';
?>

<section class="hero">
    <div class="wrap hero-grid">
        <div class="hero-text">
            <h1>Masjid Al Syakur</h1>
            <p class="alamat"><?= e($alamat) ?></p>
            <p class="masuk-sebagai">Masuk sebagai <?= e($_SESSION['usermail']) ?></p>
            <div class="aksi">
                <a class="btn" href="program.php">Lihat program</a>
                <a class="btn btn-garis" href="sarankritikuser.php">Kirim saran</a>
            </div>
        </div>
        <img class="arch" src="../img/Asset%207%20(Landsccape).jpg" alt="Masjid Al Syakur">
    </div>
</section>

<section class="section jadwal" id="jadwal">
    <div class="wrap jadwal-grid">
        <div>
            <h2>Jadwal Shalat</h2>
            <p class="jadwal-tanggal" id="jTanggal">&nbsp;</p>
            <p class="jadwal-berikut" id="jBerikut">Memuat jadwal...</p>
            <p class="jadwal-hitung" id="jHitung"></p>
            <button type="button" class="btn btn-terang" id="jUlang" hidden>Coba lagi</button>
            <p class="jadwal-sumber">Wilayah Jatimelati, Pondok Melati, Bekasi. Perhitungan Kemenag RI, data dari Aladhan.</p>
        </div>

        <ul class="jadwal-daftar" id="jDaftar">
            <li data-kunci="Fajr"><span>Subuh</span><time>--:--</time></li>
            <li data-kunci="Sunrise" class="terbit"><span>Terbit</span><time>--:--</time></li>
            <li data-kunci="Dhuhr"><span>Dzuhur</span><time>--:--</time></li>
            <li data-kunci="Asr"><span>Ashar</span><time>--:--</time></li>
            <li data-kunci="Maghrib"><span>Maghrib</span><time>--:--</time></li>
            <li data-kunci="Isha"><span>Isya</span><time>--:--</time></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Jelajahi</h2>
        <div class="jelajah">
            <a href="program.php">
                <strong>Program</strong>
                <span>Kajian, shalat berjamaah, tarawih, dan kegiatan sosial masjid.</span>
            </a>
            <a href="kepengurusan.php">
                <strong>Kepengurusan</strong>
                <span>Kenali Dewan Kemakmuran Masjid beserta tugasnya masing-masing.</span>
            </a>
            <a href="sarankritikuser.php">
                <strong>Saran &amp; Kritik</strong>
                <span>Sampaikan masukan untuk masjid dan website ini.</span>
            </a>
        </div>
    </div>
</section>

<section class="section section-mint">
    <div class="wrap visimisi">
        <div>
            <h2>Visi</h2>
            <p>Menjadi masjid yang ramah dan makmur, pusat ibadah sekaligus kebersamaan jamaah Komplek Bulog 2.</p>
        </div>
        <div>
            <h2>Misi</h2>
            <ul class="daftar">
                <li>Menyelenggarakan shalat berjamaah dan kajian rutin.</li>
                <li>Menyelenggarakan pendidikan agama untuk anak-anak dan dewasa.</li>
                <li>Menjalankan program sosial bagi jamaah dan warga sekitar.</li>
                <li>Mengelola masjid secara terbuka dan amanah.</li>
            </ul>
        </div>
    </div>
</section>

<script>
(function () {
    // ===== Pengaturan (ubah di sini kalau perlu) =====
    var LAT = -6.3160237;    // garis lintang masjid (dari pin Google Maps)
    var LON = 106.9300772;    // garis bujur masjid (dari pin Google Maps)
    var METODE = 20;          // 20 = Kemenag RI
    var ZONA = 'Asia/Jakarta';
    var OFFSET = '+07:00';    // WIB
    // =================================================

    var SHOLAT = [['Fajr', 'Subuh'], ['Dhuhr', 'Dzuhur'], ['Asr', 'Ashar'], ['Maghrib', 'Maghrib'], ['Isha', 'Isya']];
    var KUNCI = ['Fajr', 'Sunrise', 'Dhuhr', 'Asr', 'Maghrib', 'Isha'];

    var elTanggal = document.getElementById('jTanggal');
    var elBerikut = document.getElementById('jBerikut');
    var elHitung  = document.getElementById('jHitung');
    var elUlang   = document.getElementById('jUlang');
    var baris     = document.querySelectorAll('#jDaftar li');
    var data = null, timer = null, memuat = false;

    function dua(n) { return (n < 10 ? '0' : '') + n; }

    // Tanggal hari ini menurut WIB, format YYYY-MM-DD
    function tglWIB(d) { return new Intl.DateTimeFormat('en-CA', { timeZone: ZONA }).format(d); }

    // Gabung tanggal + jam (WIB) jadi satu waktu yang pasti, di zona waktu manapun pengunjung berada
    function waktu(tgl, jam) { return new Date(tgl + 'T' + jam + ':00' + OFFSET); }

    function kunciCache(tgl) { return 'jadwal:' + LAT + ',' + LON + ',' + METODE + ':' + tgl; }

    // Ambil jadwal 1 hari. Hasilnya disimpan di browser biar ga minta ulang terus.
    function ambil(tgl) {
        try {
            var cache = localStorage.getItem(kunciCache(tgl));
            if (cache) { return Promise.resolve(JSON.parse(cache)); }
        } catch (e) {}

        var p = tgl.split('-');
        var url = 'https://api.aladhan.com/v1/timings/' + p[2] + '-' + p[1] + '-' + p[0] +
                  '?latitude=' + LAT + '&longitude=' + LON + '&method=' + METODE +
                  '&timezonestring=' + ZONA;

        return fetch(url)
            .then(function (r) { if (!r.ok) { throw new Error(r.status); } return r.json(); })
            .then(function (j) {
                var hasil = {};
                KUNCI.forEach(function (k) {
                    var m = /(\d{1,2}):(\d{2})/.exec(j.data.timings[k]);
                    hasil[k] = dua(parseInt(m[1], 10)) + ':' + m[2];
                });
                try { localStorage.setItem(kunciCache(tgl), JSON.stringify(hasil)); } catch (e) {}
                return hasil;
            });
    }

    // Hapus cache hari-hari yang sudah lewat
    function bersihkan(simpan) {
        try {
            Object.keys(localStorage).forEach(function (k) {
                if (k.indexOf('jadwal:') === 0 && simpan.indexOf(k) === -1) { localStorage.removeItem(k); }
            });
        } catch (e) {}
    }

    function format(ms) {
        var d = Math.max(0, Math.floor(ms / 1000));
        var j = Math.floor(d / 3600), m = Math.floor((d % 3600) / 60), s = d % 60;
        return (j ? j + ' jam ' : '') + m + ' menit ' + dua(s) + ' detik lagi';
    }

    // Dipanggil tiap detik: cari shalat berikutnya, update hitung mundur
    function tik() {
        if (!data) { return; }
        var sekarang = new Date();

        // Ganti hari (lewat tengah malam): muat jadwal hari baru otomatis
        if (tglWIB(sekarang) !== data.hari) { if (!memuat) { muat(); } return; }

        elTanggal.textContent = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', timeZone: ZONA
        }).format(sekarang);

        var berikut = null;
        for (var i = 0; i < SHOLAT.length; i++) {
            var jam = data.jadwalHari[SHOLAT[i][0]];
            if (waktu(data.hari, jam) > sekarang) {
                berikut = { kunci: SHOLAT[i][0], nama: SHOLAT[i][1], jam: jam, w: waktu(data.hari, jam), besok: false };
                break;
            }
        }
        if (!berikut) { // sudah lewat Isya: berikutnya Subuh besok
            var jamSubuh = data.jadwalBesok.Fajr;
            berikut = { kunci: 'Fajr', nama: 'Subuh', jam: jamSubuh, w: waktu(data.besok, jamSubuh), besok: true };
        }

        elBerikut.textContent = 'Berikutnya: ' + berikut.nama + (berikut.besok ? ' besok' : '') + ' pukul ' + berikut.jam;
        elHitung.textContent = format(berikut.w - sekarang);
        baris.forEach(function (li) {
            li.classList.toggle('berikut', li.getAttribute('data-kunci') === berikut.kunci);
        });
    }

    function gagal() {
        memuat = false;
        clearInterval(timer); timer = null; data = null;
        elBerikut.textContent = 'Jadwal belum bisa dimuat.';
        elHitung.textContent = 'Periksa koneksi internet Anda, lalu coba lagi.';
        elUlang.hidden = false;
    }

    function muat() {
        memuat = true;
        elUlang.hidden = true;
        var sekarang = new Date();
        var hari  = tglWIB(sekarang);
        var besok = tglWIB(new Date(sekarang.getTime() + 86400000));

        Promise.all([ambil(hari), ambil(besok).catch(function () { return null; })])
            .then(function (h) {
                memuat = false;
                // Kalau jadwal besok gagal diambil, pakai jam hari ini sebagai perkiraan
                data = { hari: hari, besok: besok, jadwalHari: h[0], jadwalBesok: h[1] || h[0] };
                bersihkan([kunciCache(hari), kunciCache(besok)]);
                baris.forEach(function (li) {
                    li.querySelector('time').textContent = data.jadwalHari[li.getAttribute('data-kunci')];
                });
                if (!timer) { timer = setInterval(tik, 1000); }
                tik();
            })
            .catch(gagal);
    }

    elUlang.addEventListener('click', function () {
        elBerikut.textContent = 'Memuat jadwal...';
        elHitung.textContent = '';
        muat();
    });

    muat();
})();
</script>

<?php include '_bawah.php'; ?>
