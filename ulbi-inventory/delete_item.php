<?php
require_once 'includes/auth_check.php';
// Hanya Admin yang boleh menghapus barang
check_role(['Admin']);
require_once 'includes/db_connect.php';

// Cek apakah ID ada di URL dan tidak kosong
if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    // Siapkan pernyataan DELETE
    $sql = "DELETE FROM items WHERE id = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        // Bind variabel ke pernyataan sebagai parameter
        $stmt->bind_param("i", $param_id);

        // Set parameter
        $param_id = trim($_GET["id"]);

        // Coba eksekusi
        if ($stmt->execute()) {
            // Berhasil dihapus, kembali ke halaman inventaris
            header("location: inventory.php");
            exit();
        } else {
            echo "Oops! Terjadi kesalahan. Silakan coba lagi nanti.";
        }
        $stmt->close();
    }
} else {
    // Jika ID tidak valid, kembali ke halaman inventaris
    header("location: inventory.php");
    exit();
}

$mysqli->close();
?>