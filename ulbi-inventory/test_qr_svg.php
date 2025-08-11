<?php
// Tampilkan semua error untuk debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Panggil autoloader Composer
require_once 'vendor/autoload.php';
use chillerlan\QRCode\{QRCode, QROptions};

// --- PERUBAHAN UTAMA ADA DI SINI ---
// Kita membuat konfigurasi untuk memaksa output menjadi SVG
$options = new QROptions([
    'outputType' => QRCode::OUTPUT_MARKUP_SVG,
    'eccLevel'   => QRCode::ECC_L,
]);
// ------------------------------------

$data = 'https://www.ulbi.ac.id/';
$file_svg = 'qrcodes/final_test.svg'; // Nama file diubah menjadi .svg

try {
    // Buat instance QRCode dengan opsi baru
    $qrcode = new QRCode($options);

    // Render dan simpan file SVG
    $qrcode->render($data, $file_svg);

    echo "<h2>SUKSES!</h2>";
    echo "<p>File SVG berhasil dibuat. Coba lihat gambar di bawah ini:</p>";
    // Tampilkan gambar SVG
    echo "<img src='" . htmlspecialchars($file_svg) . "' alt='QR Code SVG' width='200' height='200'>";

} catch (Exception $e) {
    echo "<h2>GAGAL!</h2>";
    echo "<p>Terjadi error: " . $e->getMessage() . "</p>";
}
?>