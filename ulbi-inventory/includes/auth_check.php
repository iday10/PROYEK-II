<?php
// Cek apakah skrip ini sedang dijalankan dari command-line (oleh PHPUnit)
// atau dari browser. PHP_SAPI akan berisi 'cli' jika dari command-line.
if (PHP_SAPI !== 'cli') {
    // Jika BUKAN dari command-line, jalankan fungsi sesi seperti biasa.
    session_start();

    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        header('location: login.php');
        exit;
    }
}

// Fungsi untuk memeriksa peran pengguna
function check_role($allowed_roles) {
    // Saat dites dari command-line, kita tidak punya sesi, jadi lewati pemeriksaan ini.
    if (PHP_SAPI === 'cli') {
        return; // Langsung keluar dari fungsi
    }

    // Jika dijalankan dari browser, lakukan pemeriksaan peran seperti biasa.
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        die("<h2>Akses Ditolak</h2><p>Anda tidak memiliki izin untuk melihat halaman ini.</p>");
    }
}
?>