<?php
// Zona waktu WIB, biar tanggal dan tahun dari PHP pas (tidak telat di pergantian tahun)
date_default_timezone_set('Asia/Jakarta');

// Alamat dasar projek. Kalau nama folder di htdocs beda, ganti di sini aja.
define('BASE_URL', '/web-masjid');

// Biar error database kebaca jelas pas belajar/ngetes
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = mysqli_connect('localhost', 'root', '', 'dbkeluarga');
mysqli_set_charset($conn, 'utf8mb4');
