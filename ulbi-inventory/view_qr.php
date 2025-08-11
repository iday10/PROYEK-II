<?php
// Cek apakah parameter 'file' ada di URL
if (isset($_GET['file']) && !empty($_GET['file'])) {
    $filepath = $_GET['file'];

    // Keamanan: Pastikan file yang diminta ada di dalam folder 'qrcodes'
    // dan merupakan file .png untuk mencegah akses ke file lain di server.
    $baseDir = 'qrcodes/';
    if (strpos($filepath, $baseDir) === 0 && file_exists($filepath) && pathinfo($filepath, PATHINFO_EXTENSION) == 'png') {

        // Atur header Content-Type menjadi image/png.
        // Ini adalah perintah kunci yang memberitahu browser untuk menampilkan file sebagai gambar.
        header('Content-Type: image/png');

        // Baca dan keluarkan isi file gambar
        readfile($filepath);

        // Hentikan eksekusi skrip
        exit;
    }
}

// Jika file tidak ditemukan atau tidak valid, tampilkan pesan error
http_response_code(404);
echo "Error 404: File tidak ditemukan.";
?>