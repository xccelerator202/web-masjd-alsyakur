</main>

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
