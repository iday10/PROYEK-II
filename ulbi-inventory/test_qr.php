<?php
echo "Memulai tes pembuatan QR Code...<br>";

// Tampilkan semua error untuk debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Panggil autoloader Composer
require_once 'vendor/autoload.php';
use chillerlan\QRCode\QRCode;

// Data sederhana untuk di-encode
$data = 'https://www.ulbi.ac.id/';

// Path file output
$file = 'qrcodes/test_output.png';

try {
    // Coba render QR Code
    (new QRCode)->render($data, $file);

    // Jika berhasil, tampilkan pesan sukses dan gambarnya
    echo "SUKSES! QR Code berhasil dibuat.<br>";
    echo "Silakan cek file: " . htmlspecialchars($file) . "<br>";
    echo "<img src='" . htmlspecialchars($file) . "' alt='QR Code'>";

} catch (Exception $e) {
    // Jika gagal, tangkap dan tampilkan pesan error yang jelas
    echo "GAGAL! Terjadi error: " . $e->getMessage();
}
?>