<?php
require_once 'includes/db_connect.php';

// Atur header agar outputnya berupa JSON
header('Content-Type: application/json');

// Query untuk mengambil jumlah transaksi 'keluar' per bulan, selama 6 bulan terakhir
$sql = "SELECT DATE_FORMAT(tanggal, '%Y-%m') AS bulan, COUNT(id) AS jumlah 
        FROM transactions 
        WHERE tipe_transaksi = 'keluar' AND tanggal >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
        GROUP BY bulan 
        ORDER BY bulan ASC";

$result = $mysqli->query($sql);

// Siapkan array untuk menampung data
$data = [
    'labels' => [],
    'values' => []
];

if ($result) {
    foreach ($result as $row) {
        $data['labels'][] = $row['bulan'];
        $data['values'][] = (int)$row['jumlah'];
    }
}

// Keluarkan data dalam format JSON
echo json_encode($data);

$mysqli->close();
?>