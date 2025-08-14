<?php
// Konfigurasi Database
$db_host = 'localhost';
$db_user = 'root';
$db_pass = ''; // Biasanya kosong jika menggunakan XAMPP default
$db_name = 'db_sekolah';

// Membuat koneksi
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
// Set timezone jika perlu
date_default_timezone_set('Asia/Jakarta');
?>