<?php
// Definisikan konstanta koneksi
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'ulbi_inventory_db');

// Buat koneksi menggunakan MySQLi
$mysqli = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Periksa koneksi
if ($mysqli === false) {
    die("ERROR: Tidak dapat terhubung. " . $mysqli->connect_error);
}
?>