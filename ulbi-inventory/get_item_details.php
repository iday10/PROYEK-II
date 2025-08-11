<?php
require_once 'includes/db_connect.php';

// Atur header agar outputnya berupa JSON
header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'ID tidak valid.'];

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $item_id = intval($_GET['id']);

    $sql = "SELECT nama_barang, jumlah FROM items WHERE id = ?";
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("i", $item_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $item = $result->fetch_assoc();
            $response = [
                'success' => true,
                'nama_barang' => $item['nama_barang'],
                'jumlah' => $item['jumlah']
            ];
        } else {
            $response['message'] = 'Barang tidak ditemukan.';
        }
        $stmt->close();
    } else {
        $response['message'] = 'Gagal menyiapkan query.';
    }
}

echo json_encode($response);
$mysqli->close();
?>