<?php if ($aktif !== 'beranda'): ?>
    <div class="wrap kembali">
        <a class="btn btn-garis" href="landing_page.php">Kembali ke Beranda</a>
    </div>
<?php endif; ?>

<?php
// Titik masjid di Google Maps (diambil dari link yang dikasih)
$peta_link  = 'https://maps.app.goo.gl/zoJmNdoeHvUtGqFD8';
$peta_embed = 'https://www.google.com/maps?q=-6.3160237,106.9300772&hl=id&z=17&output=embed';
?>
<footer class="footer">
    <div class="wrap footer-grid">
        <div>
            <p><strong>Masjid Al Syakur</strong></p>
            <p><?= e($alamat) ?></p>
            <a class="btn btn-terang btn-kecil" href="<?= e($peta_link) ?>" target="_blank" rel="noopener">Buka di Google Maps</a>
            <p class="hak">&copy;<?= date('Y') ?> Jovan Vikesha Ramadhan.</p>
        </div>

        <iframe class="peta" src="<?= e($peta_embed) ?>" title="Peta lokasi Masjid Al Syakur"
                loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </div>
</footer>

<script>
    var tombolMenu = document.querySelector('.menu-btn');
    var menu = document.getElementById('menu');
    tombolMenu.addEventListener('click', function () {
        var buka = menu.classList.toggle('open');
        tombolMenu.setAttribute('aria-expanded', buka);
    });
</script>
</body>
</html>
