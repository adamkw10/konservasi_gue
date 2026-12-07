
<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'konservasi_energi_adamkw';

$koneksi = new mysqli($host, $user, $password, $database);

if ($koneksi->connect_error) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa config/koneksi.php dan pastikan MySQL berjalan.');
}

$koneksi->set_charset('utf8mb4');
date_default_timezone_set('Asia/Jakarta');
