<?php
// Mulai sesi untuk mengaksesnya
session_start();

// Hancurkan semua data sesi
session_destroy();

// Arahkan kembali ke halaman login
header('location: login.php');
exit;
?>