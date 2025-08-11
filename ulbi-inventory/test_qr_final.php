<?php
// Tampilkan semua error untuk debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Panggil autoloader Composer
require_once 'vendor/autoload.php';
use chillerlan\QRCode\QRCode;

// --- SEMUA LOGIKA DIJALANKAN TERLEBIH DAHULU ---

$data = 'https://www.ulbi.ac.id/';
$file = 'qrcodes/final_test.png';
$success = false;
$errorMessage = '';

try {
    // Hapus output buffer yang mungkin sudah ada (seperti spasi atau teks)
    if (ob_get_level() > 0) {
        ob_clean();
    }

    // Buat QR Code
    (new QRCode)->render($data, $file);

    // Verifikasi bahwa file benar-benar dibuat dan tidak kosong
    if (file_exists($file) && filesize($file) > 0) {
        $success = true;
    } else {
        $errorMessage = "File gambar tidak dapat dibuat atau isinya kosong.";
    }

} catch (Exception $e) {
    $errorMessage = "Terjadi exception: " . $e->getMessage();
}

// --- SETELAH SEMUA LOGIKA SELESAI, BARU TAMPILKAN HASILNYA ---
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hasil Tes Final QR Code</title>
</head>
<body>
    <h1>Hasil Tes Final</h1>
    <?php if ($success): ?>
        <div style="color: green; border: 1px solid green; padding: 10px;">
            <h2>SUKSES!</h2>
            <p>QR Code berhasil dibuat dan diverifikasi.</p>
            <p>File: <?php echo htmlspecialchars($file); ?></p>
            <img src="<?php echo htmlspecialchars($file); ?>" alt="QR Code yang Valid">
        </div>
    <?php else: ?>
        <div style="color: red; border: 1px solid red; padding: 10px;">
            <h2>GAGAL!</h2>
            <p><?php echo htmlspecialchars($errorMessage); ?></p>
        </div>
    <?php endif; ?>
</body>
</html>