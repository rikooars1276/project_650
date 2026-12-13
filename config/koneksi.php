<?php
// Koneksi ke database. Saat pindah ke hosting, cukup ubah 4 nilai di bawah ini.
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_650rikoo';

// Semua error MySQL dilempar sebagai exception supaya bisa ditangkap try/catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $koneksi = new mysqli($host, $user, $pass, $db);
    $koneksi->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL aktif dan isi config/koneksi.php sudah benar.');
}
